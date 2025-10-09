export default function dragDropGroup({group, canSort, state, statePath, wire, orderKey, live}) {
    return {
        group: group,
        wire: wire,
        state: state,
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
                onAdd: (evt) => this.onAdd(evt)
            });
        },
        onEnd(evt) {
            if (evt.oldIndex !== evt.newIndex && evt.from === evt.to) {
                // Same group reordering
                const stateEntries = Object.entries(this.state);
                const [movedEntry] = stateEntries.splice(evt.oldIndex, 1);

                stateEntries.splice(evt.newIndex, 0, movedEntry);
                stateEntries.forEach(([_, value], index) => {
                    if (value?.position !== undefined) value.position = index;
                });

                this.state = Object.fromEntries(stateEntries);
                console.log(stateEntries, Object.fromEntries(stateEntries));
                wire.set(this.statePath, this.state, this.live);

            } else if (evt.from !== evt.to) {
                const fromGroupHtml = evt.from.closest('.drag-drop--group');
                const fromGroup = Alpine.mergeProxies(fromGroupHtml._x_dataStack);
                // const fromEntries = Object.entries(wire.get(fromGroup.statePath));

                const toGroupHtml = evt.to.closest('.drag-drop--group');
                const toGroup = Alpine.mergeProxies(toGroupHtml._x_dataStack);
                // const toEntries = Object.entries(wire.get(toGroup.statePath));

                // const movedEntry = fromEntries[evt.oldIndex];
                //
                // fromEntries.splice(evt.oldIndex, 1);
                // toEntries.splice(evt.newIndex, 0, movedEntry);
                // fromEntries.forEach(([_, value], index) => {
                //     if (value?.position !== undefined) value.position = index;
                // });
                // toEntries.forEach(([_, value], index) => {
                //     if (value?.position !== undefined) value.position = index;
                // });
                //
                // wire.set(fromGroup.statePath, Object.fromEntries(fromEntries), false);
                // wire.set(toGroup.statePath, Object.fromEntries(toEntries), false);

                if (toGroup.live || fromGroup.live) {
                    wire.$refresh();
                }
            }
        },
        onRemove(evt) {
            // Item moved between different groups
            const stateEntries = Object.entries(wire.get(this.statePath));

            // Remove the item from source group
            stateEntries.splice(evt.oldIndex, 1);
            stateEntries.forEach(([_, value], index) => {
                if (value?.position !== undefined) value.position = index;
            });

            wire.set(this.statePath, Object.fromEntries(stateEntries), false);
            this.state = wire.get(this.statePath);
        },
        onAdd(evt) {
            const parent = evt.from.closest('.drag-drop--group');
            const fromGroup = Alpine.mergeProxies(parent._x_dataStack);
            const fromState = Object.entries(wire.get(fromGroup.statePath));
            const movedEntry = fromState[evt.oldIndex];
            let stateEntriesProxy = wire.get(this.statePath)
            stateEntriesProxy[movedEntry[0]] = movedEntry[1];
            let stateEntries = Object.entries(stateEntriesProxy);

            stateEntries.splice(stateEntries.length - 1, 1);
            stateEntries.splice(evt.newIndex, 0, movedEntry);
            stateEntries.forEach(([key, value], index) => {
                if (value?.position !== undefined) value.position = index;
            });

            wire.set(this.statePath, Object.fromEntries(stateEntries), false);
        }
    }
}
