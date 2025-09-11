export default function dragDropSelectAction({
                                                 group,
                                                 wire,
                                                 filters,
                                                 alpineClickHandler,
                                                 actionName,
                                                 actionContext,
                                                 actionArguments
                                             }) {
    return {
        group: group,
        wire: wire,
        init() {
            new Sortable(this.$el, {
                fallbackOnBody: true,
                group: {
                    name: group,
                    pull: 'clone',
                    put: false
                },
                forceFallback: true,
                filter: filters,
                animation: 150,
                sort: false,
                onEnd: this.action,
            });
        },
        action(evt) {

            function getParentAlpineComponent(el) {
                let currentParent = el.parentNode;

                while (currentParent && !(currentParent instanceof Document)) {
                    if (currentParent.hasAttribute('x-data')) {
                        return currentParent;
                    }

                    currentParent = currentParent.parentNode;
                }

                return null;
            }

            const clone = evt.item;
            let parentOfClone = getParentAlpineComponent(clone)
            if (clone === null) {
                return;
            }
            let parentCloneData = Alpine.mergeProxies(parentOfClone._x_dataStack)
            let statePath = parentCloneData.statePath;
            if (statePath === undefined || statePath === null) {
                return;
            }

            const siblings = Array.from(clone.parentNode.children);
            const position = siblings.indexOf(clone);
            const option = clone.getAttribute('drag-drop-select-option');
            clone.remove()


            if (alpineClickHandler === null || alpineClickHandler === undefined || alpineClickHandler === '') {
                if (actionArguments.length === 0) {
                    actionArguments = {}
                }
                actionArguments.path = statePath;
                actionArguments.position = position;
                actionArguments.option = option;

                wire.mountAction(actionName, actionArguments, actionContext);
                return;
            }

            const dynamicAlpineClickHandler = new Function('path', 'position', 'option', alpineClickHandler);
            dynamicAlpineClickHandler(statePath, position, option);
        },
    }
}
