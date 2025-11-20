export default function dragDropGroup({group, canSort, statePath, wire, orderKey, live}) {
    return {
        group: group,
        wire: wire,
        statePath: statePath,
        sort: canSort,
        orderKey: orderKey,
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
                onEnd: (evt) => this.onEnd(evt),
                onRemove: (evt) => this.onRemove(evt),
            });
        },
        reCreateOrderFromArray(stateEntries) {
            stateEntries.forEach(([_, object], index) => object[orderKey] = index)
            return stateEntries
        },
        getStateEntriesArray(state) {
            if (state === undefined) return []
            if (typeof state !== 'object') return []
            if (Array.isArray(state)) return state.map((item, index) => [index, item])
            return Object.entries(state).sort((a, b) => {
                const posA = a[1][orderKey] ?? Infinity; // Use Infinity if valueposition is undefined
                const posB = b[1][orderKey] ?? Infinity;
                return posA - posB;
            })
        },
        onEnd(evt) {

            if (evt.oldIndex !== evt.newIndex && evt.from === evt.to) {
                // Same group reordering
                let stateEntries = this.getStateEntriesArray(wire.get(this.statePath));
                const [movedEntry] = stateEntries.splice(evt.oldIndex, 1);

                stateEntries.splice(evt.newIndex, 0, movedEntry);
                stateEntries = this.reCreateOrderFromArray(stateEntries);

                wire.set(this.statePath, Object.fromEntries(stateEntries), false);
            }
        },
        onRemove(evt) {
            const newComponent = evt.to.closest('.drag-drop--group');
            const newDragDropGroup = Alpine.mergeProxies(newComponent._x_dataStack);
            let newStates = this.getStateEntriesArray(wire.get(newDragDropGroup.statePath));
            let oldStates = this.getStateEntriesArray(wire.get(this.statePath));
            let movedEntry = oldStates[evt.oldIndex];

            // Remove the item from source group
            console.log('remove');
            oldStates.splice(evt.oldIndex, 1);
            oldStates = this.reCreateOrderFromArray(oldStates);

            wire.set(this.statePath, Object.fromEntries(oldStates), false);

            // Add to the new group
            console.log('add');
            newStates.splice(evt.newIndex, 0, movedEntry);
            newStates = this.reCreateOrderFromArray(newStates);

            wire.set(newDragDropGroup.statePath, Object.fromEntries(newStates), false);

            wire.$refresh();
        },
    }
}
