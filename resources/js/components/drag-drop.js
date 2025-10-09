export default function dragDropGroup({group, canSort, state, statePath, wire, live}) {
    return {
        group: group,
        wire: wire,
        state: state,
        statePath: statePath,
        sort: canSort,
        live: live,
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
                    if (evt.oldIndex !== evt.newIndex && evt.from === evt.to) {
                        // Convert the state to an array of entries
                        const stateEntries = Object.entries(this.state);

                        // Move element from old to new position
                        const [movedEntry] = stateEntries.splice(evt.oldIndex, 1);
                        stateEntries.splice(evt.newIndex, 0, movedEntry);

                        // Create new state object with reordered items
                        const newState = {};
                        stateEntries.forEach(([key, value], index) => {
                            // Update position if it exists
                            if (value && typeof value === 'object' && value.hasOwnProperty('position')) {
                                value.position = index;
                            }
                            newState[key] = value;
                        });

                        // Update Livewire state
                        this.state = newState;

                        // Optional: Explicitly notify Livewire (if entangle doesn't trigger)

                        wire.set(this.statePath, newState);
                    }
                }
            });
        }
    }
}
