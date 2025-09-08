export default function dragDropGroup({group, canSort, state, wire,}) {
    return {
        group: group,
        wire: wire,
        state: state,
        sort: canSort,
        init() {
            const element = this.$el.querySelector('.drag-drop__fieldset');
            new Sortable(element, {
                fallbackOnBody: true,
                group: group,
                animation: 150,
                sort: canSort,
            });
        }
    }
}
