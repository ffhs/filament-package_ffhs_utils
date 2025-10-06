export default function dragDropGroup({group, canSort, state, statePath, wire,}) {
    return {
        group: group,
        wire: wire,
        state: state,
        statePath: statePath,
        sort: canSort,
        init() {
            const element = this.$el.querySelector('.drag-drop__fieldset');
            new Sortable(element, {
                forceFallback: true,
                fallbackOnBody: true,
                group: group,
                animation: 150,
                sort: canSort,
                filter: '.drag_drop--item:not(.drag-drop--group)',
                preventOnFilter: false,
                onEnd: (evt) => {
                    if (evt.oldIndex !== evt.newIndex) {
                        // Konvertiere das Proxy-Objekt zu einem Array der Werte
                        const stateEntries = Object.entries(this.state);

                        // Element von alter zu neuer Position verschieben
                        const [movedEntry] = stateEntries.splice(evt.oldIndex, 1);
                        stateEntries.splice(evt.newIndex, 0, movedEntry);

                        // Aktualisiere nur die lokalen Daten ohne Livewire-Update
                        stateEntries.forEach(([key, value], index) => {
                            // Aktualisiere die Position falls vorhanden
                            if (value && typeof value === 'object' && value.hasOwnProperty('position')) {
                                this.state[key].position = index;
                            }
                        });

                        // Kein wire.set() - nur lokale Änderungen
                    }
                }
            });
        }
    }
}
