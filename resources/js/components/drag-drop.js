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
            });
        }
    }
}
