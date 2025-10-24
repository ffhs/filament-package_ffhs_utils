// resources/js/components/drag-drop_action.js
function dragDropAction({ group, wire, alpineClickHandler, actionName, actionContext, actionArguments }) {
  return {
    group,
    wire,
    init() {
      new Sortable(this.$el, {
        fallbackOnBody: true,
        group: {
          name: group,
          pull: "clone",
          put: false
        },
        forceFallback: true,
        animation: 150,
        sort: false,
        onEnd: this.action
      });
    },
    action(evt) {
      function getParentAlpineComponent(el) {
        let currentParent = el.parentNode;
        while (currentParent && !(currentParent instanceof Document)) {
          if (currentParent.hasAttribute("x-data")) {
            return currentParent;
          }
          currentParent = currentParent.parentNode;
        }
        return null;
      }
      const clone = evt.item;
      let parentOfClone = getParentAlpineComponent(clone);
      if (clone === null) {
        return;
      }
      let parentCloneData = Alpine.mergeProxies(parentOfClone._x_dataStack);
      let statePath = parentCloneData.statePath;
      if (statePath === void 0 || statePath === null) {
        return;
      }
      const siblings = Array.from(clone.parentNode.children);
      const position = siblings.indexOf(clone);
      clone.remove();
      if (alpineClickHandler === null || alpineClickHandler === void 0 || alpineClickHandler === "") {
        if (actionArguments.length === 0) {
          actionArguments = {};
        }
        actionArguments.path = statePath;
        actionArguments.position = position;
        wire.mountAction(actionName, actionArguments, actionContext);
        return;
      }
      const dynamicAlpineClickHandler = new Function("path", "position", alpineClickHandler);
      dynamicAlpineClickHandler(statePath, position);
    }
  };
}
export {
  dragDropAction as default
};
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsiLi4vLi4vanMvY29tcG9uZW50cy9kcmFnLWRyb3BfYWN0aW9uLmpzIl0sCiAgInNvdXJjZXNDb250ZW50IjogWyJleHBvcnQgZGVmYXVsdCBmdW5jdGlvbiBkcmFnRHJvcEFjdGlvbih7Z3JvdXAsIHdpcmUsIGFscGluZUNsaWNrSGFuZGxlciwgYWN0aW9uTmFtZSwgYWN0aW9uQ29udGV4dCwgYWN0aW9uQXJndW1lbnRzfSkge1xyXG4gICAgcmV0dXJuIHtcclxuICAgICAgICBncm91cDogZ3JvdXAsXHJcbiAgICAgICAgd2lyZTogd2lyZSxcclxuICAgICAgICBpbml0KCkge1xyXG4gICAgICAgICAgICBuZXcgU29ydGFibGUodGhpcy4kZWwsIHtcclxuICAgICAgICAgICAgICAgIGZhbGxiYWNrT25Cb2R5OiB0cnVlLFxyXG4gICAgICAgICAgICAgICAgZ3JvdXA6IHtcclxuICAgICAgICAgICAgICAgICAgICBuYW1lOiBncm91cCxcclxuICAgICAgICAgICAgICAgICAgICBwdWxsOiAnY2xvbmUnLFxyXG4gICAgICAgICAgICAgICAgICAgIHB1dDogZmFsc2VcclxuICAgICAgICAgICAgICAgIH0sXHJcbiAgICAgICAgICAgICAgICBmb3JjZUZhbGxiYWNrOiB0cnVlLFxyXG4gICAgICAgICAgICAgICAgYW5pbWF0aW9uOiAxNTAsXHJcbiAgICAgICAgICAgICAgICBzb3J0OiBmYWxzZSxcclxuICAgICAgICAgICAgICAgIG9uRW5kOiB0aGlzLmFjdGlvbixcclxuICAgICAgICAgICAgfSk7XHJcbiAgICAgICAgfSxcclxuICAgICAgICBhY3Rpb24oZXZ0KSB7XHJcblxyXG4gICAgICAgICAgICBmdW5jdGlvbiBnZXRQYXJlbnRBbHBpbmVDb21wb25lbnQoZWwpIHtcclxuICAgICAgICAgICAgICAgIGxldCBjdXJyZW50UGFyZW50ID0gZWwucGFyZW50Tm9kZTtcclxuXHJcbiAgICAgICAgICAgICAgICB3aGlsZSAoY3VycmVudFBhcmVudCAmJiAhKGN1cnJlbnRQYXJlbnQgaW5zdGFuY2VvZiBEb2N1bWVudCkpIHtcclxuICAgICAgICAgICAgICAgICAgICBpZiAoY3VycmVudFBhcmVudC5oYXNBdHRyaWJ1dGUoJ3gtZGF0YScpKSB7XHJcbiAgICAgICAgICAgICAgICAgICAgICAgIHJldHVybiBjdXJyZW50UGFyZW50O1xyXG4gICAgICAgICAgICAgICAgICAgIH1cclxuXHJcbiAgICAgICAgICAgICAgICAgICAgY3VycmVudFBhcmVudCA9IGN1cnJlbnRQYXJlbnQucGFyZW50Tm9kZTtcclxuICAgICAgICAgICAgICAgIH1cclxuXHJcbiAgICAgICAgICAgICAgICByZXR1cm4gbnVsbDtcclxuICAgICAgICAgICAgfVxyXG5cclxuICAgICAgICAgICAgY29uc3QgY2xvbmUgPSBldnQuaXRlbTtcclxuICAgICAgICAgICAgbGV0IHBhcmVudE9mQ2xvbmUgPSBnZXRQYXJlbnRBbHBpbmVDb21wb25lbnQoY2xvbmUpXHJcbiAgICAgICAgICAgIGlmIChjbG9uZSA9PT0gbnVsbCkge1xyXG4gICAgICAgICAgICAgICAgcmV0dXJuO1xyXG4gICAgICAgICAgICB9XHJcbiAgICAgICAgICAgIGxldCBwYXJlbnRDbG9uZURhdGEgPSBBbHBpbmUubWVyZ2VQcm94aWVzKHBhcmVudE9mQ2xvbmUuX3hfZGF0YVN0YWNrKVxyXG4gICAgICAgICAgICBsZXQgc3RhdGVQYXRoID0gcGFyZW50Q2xvbmVEYXRhLnN0YXRlUGF0aDtcclxuICAgICAgICAgICAgaWYgKHN0YXRlUGF0aCA9PT0gdW5kZWZpbmVkIHx8IHN0YXRlUGF0aCA9PT0gbnVsbCkge1xyXG4gICAgICAgICAgICAgICAgcmV0dXJuO1xyXG4gICAgICAgICAgICB9XHJcblxyXG4gICAgICAgICAgICBjb25zdCBzaWJsaW5ncyA9IEFycmF5LmZyb20oY2xvbmUucGFyZW50Tm9kZS5jaGlsZHJlbik7XHJcbiAgICAgICAgICAgIGNvbnN0IHBvc2l0aW9uID0gc2libGluZ3MuaW5kZXhPZihjbG9uZSk7XHJcblxyXG4gICAgICAgICAgICBjbG9uZS5yZW1vdmUoKVxyXG5cclxuXHJcbiAgICAgICAgICAgIGlmIChhbHBpbmVDbGlja0hhbmRsZXIgPT09IG51bGwgfHwgYWxwaW5lQ2xpY2tIYW5kbGVyID09PSB1bmRlZmluZWQgfHwgYWxwaW5lQ2xpY2tIYW5kbGVyID09PSAnJykge1xyXG4gICAgICAgICAgICAgICAgaWYgKGFjdGlvbkFyZ3VtZW50cy5sZW5ndGggPT09IDApIHtcclxuICAgICAgICAgICAgICAgICAgICBhY3Rpb25Bcmd1bWVudHMgPSB7fVxyXG4gICAgICAgICAgICAgICAgfVxyXG4gICAgICAgICAgICAgICAgYWN0aW9uQXJndW1lbnRzLnBhdGggPSBzdGF0ZVBhdGg7XHJcbiAgICAgICAgICAgICAgICBhY3Rpb25Bcmd1bWVudHMucG9zaXRpb24gPSBwb3NpdGlvbjtcclxuXHJcbiAgICAgICAgICAgICAgICB3aXJlLm1vdW50QWN0aW9uKGFjdGlvbk5hbWUsIGFjdGlvbkFyZ3VtZW50cywgYWN0aW9uQ29udGV4dCk7XHJcbiAgICAgICAgICAgICAgICByZXR1cm47XHJcbiAgICAgICAgICAgIH1cclxuXHJcbiAgICAgICAgICAgIGNvbnN0IGR5bmFtaWNBbHBpbmVDbGlja0hhbmRsZXIgPSBuZXcgRnVuY3Rpb24oXCJwYXRoXCIsIFwicG9zaXRpb25cIiwgYWxwaW5lQ2xpY2tIYW5kbGVyKTtcclxuICAgICAgICAgICAgZHluYW1pY0FscGluZUNsaWNrSGFuZGxlcihzdGF0ZVBhdGgsIHBvc2l0aW9uKVxyXG4gICAgICAgIH0sXHJcbiAgICB9XHJcbn1cclxuIl0sCiAgIm1hcHBpbmdzIjogIjtBQUFlLFNBQVIsZUFBZ0MsRUFBQyxPQUFPLE1BQU0sb0JBQW9CLFlBQVksZUFBZSxnQkFBZSxHQUFHO0FBQ2xILFNBQU87QUFBQSxJQUNIO0FBQUEsSUFDQTtBQUFBLElBQ0EsT0FBTztBQUNILFVBQUksU0FBUyxLQUFLLEtBQUs7QUFBQSxRQUNuQixnQkFBZ0I7QUFBQSxRQUNoQixPQUFPO0FBQUEsVUFDSCxNQUFNO0FBQUEsVUFDTixNQUFNO0FBQUEsVUFDTixLQUFLO0FBQUEsUUFDVDtBQUFBLFFBQ0EsZUFBZTtBQUFBLFFBQ2YsV0FBVztBQUFBLFFBQ1gsTUFBTTtBQUFBLFFBQ04sT0FBTyxLQUFLO0FBQUEsTUFDaEIsQ0FBQztBQUFBLElBQ0w7QUFBQSxJQUNBLE9BQU8sS0FBSztBQUVSLGVBQVMseUJBQXlCLElBQUk7QUFDbEMsWUFBSSxnQkFBZ0IsR0FBRztBQUV2QixlQUFPLGlCQUFpQixFQUFFLHlCQUF5QixXQUFXO0FBQzFELGNBQUksY0FBYyxhQUFhLFFBQVEsR0FBRztBQUN0QyxtQkFBTztBQUFBLFVBQ1g7QUFFQSwwQkFBZ0IsY0FBYztBQUFBLFFBQ2xDO0FBRUEsZUFBTztBQUFBLE1BQ1g7QUFFQSxZQUFNLFFBQVEsSUFBSTtBQUNsQixVQUFJLGdCQUFnQix5QkFBeUIsS0FBSztBQUNsRCxVQUFJLFVBQVUsTUFBTTtBQUNoQjtBQUFBLE1BQ0o7QUFDQSxVQUFJLGtCQUFrQixPQUFPLGFBQWEsY0FBYyxZQUFZO0FBQ3BFLFVBQUksWUFBWSxnQkFBZ0I7QUFDaEMsVUFBSSxjQUFjLFVBQWEsY0FBYyxNQUFNO0FBQy9DO0FBQUEsTUFDSjtBQUVBLFlBQU0sV0FBVyxNQUFNLEtBQUssTUFBTSxXQUFXLFFBQVE7QUFDckQsWUFBTSxXQUFXLFNBQVMsUUFBUSxLQUFLO0FBRXZDLFlBQU0sT0FBTztBQUdiLFVBQUksdUJBQXVCLFFBQVEsdUJBQXVCLFVBQWEsdUJBQXVCLElBQUk7QUFDOUYsWUFBSSxnQkFBZ0IsV0FBVyxHQUFHO0FBQzlCLDRCQUFrQixDQUFDO0FBQUEsUUFDdkI7QUFDQSx3QkFBZ0IsT0FBTztBQUN2Qix3QkFBZ0IsV0FBVztBQUUzQixhQUFLLFlBQVksWUFBWSxpQkFBaUIsYUFBYTtBQUMzRDtBQUFBLE1BQ0o7QUFFQSxZQUFNLDRCQUE0QixJQUFJLFNBQVMsUUFBUSxZQUFZLGtCQUFrQjtBQUNyRixnQ0FBMEIsV0FBVyxRQUFRO0FBQUEsSUFDakQ7QUFBQSxFQUNKO0FBQ0o7IiwKICAibmFtZXMiOiBbXQp9Cg==
