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
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsiLi4vLi4vanMvY29tcG9uZW50cy9kcmFnLWRyb3BfYWN0aW9uLmpzIl0sCiAgInNvdXJjZXNDb250ZW50IjogWyJleHBvcnQgZGVmYXVsdCBmdW5jdGlvbiBkcmFnRHJvcEFjdGlvbih7Z3JvdXAsIHdpcmUsIGFscGluZUNsaWNrSGFuZGxlciwgYWN0aW9uTmFtZSwgYWN0aW9uQ29udGV4dCwgYWN0aW9uQXJndW1lbnRzfSkge1xuICAgIHJldHVybiB7XG4gICAgICAgIGdyb3VwOiBncm91cCxcbiAgICAgICAgd2lyZTogd2lyZSxcbiAgICAgICAgaW5pdCgpIHtcbiAgICAgICAgICAgIG5ldyBTb3J0YWJsZSh0aGlzLiRlbCwge1xuICAgICAgICAgICAgICAgIGZhbGxiYWNrT25Cb2R5OiB0cnVlLFxuICAgICAgICAgICAgICAgIGdyb3VwOiB7XG4gICAgICAgICAgICAgICAgICAgIG5hbWU6IGdyb3VwLFxuICAgICAgICAgICAgICAgICAgICBwdWxsOiAnY2xvbmUnLFxuICAgICAgICAgICAgICAgICAgICBwdXQ6IGZhbHNlXG4gICAgICAgICAgICAgICAgfSxcbiAgICAgICAgICAgICAgICBmb3JjZUZhbGxiYWNrOiB0cnVlLFxuICAgICAgICAgICAgICAgIGFuaW1hdGlvbjogMTUwLFxuICAgICAgICAgICAgICAgIHNvcnQ6IGZhbHNlLFxuICAgICAgICAgICAgICAgIG9uRW5kOiB0aGlzLmFjdGlvbixcbiAgICAgICAgICAgIH0pO1xuICAgICAgICB9LFxuICAgICAgICBhY3Rpb24oZXZ0KSB7XG5cbiAgICAgICAgICAgIGZ1bmN0aW9uIGdldFBhcmVudEFscGluZUNvbXBvbmVudChlbCkge1xuICAgICAgICAgICAgICAgIGxldCBjdXJyZW50UGFyZW50ID0gZWwucGFyZW50Tm9kZTtcblxuICAgICAgICAgICAgICAgIHdoaWxlIChjdXJyZW50UGFyZW50ICYmICEoY3VycmVudFBhcmVudCBpbnN0YW5jZW9mIERvY3VtZW50KSkge1xuICAgICAgICAgICAgICAgICAgICBpZiAoY3VycmVudFBhcmVudC5oYXNBdHRyaWJ1dGUoJ3gtZGF0YScpKSB7XG4gICAgICAgICAgICAgICAgICAgICAgICByZXR1cm4gY3VycmVudFBhcmVudDtcbiAgICAgICAgICAgICAgICAgICAgfVxuXG4gICAgICAgICAgICAgICAgICAgIGN1cnJlbnRQYXJlbnQgPSBjdXJyZW50UGFyZW50LnBhcmVudE5vZGU7XG4gICAgICAgICAgICAgICAgfVxuXG4gICAgICAgICAgICAgICAgcmV0dXJuIG51bGw7XG4gICAgICAgICAgICB9XG5cbiAgICAgICAgICAgIGNvbnN0IGNsb25lID0gZXZ0Lml0ZW07XG4gICAgICAgICAgICBsZXQgcGFyZW50T2ZDbG9uZSA9IGdldFBhcmVudEFscGluZUNvbXBvbmVudChjbG9uZSlcbiAgICAgICAgICAgIGlmIChjbG9uZSA9PT0gbnVsbCkge1xuICAgICAgICAgICAgICAgIHJldHVybjtcbiAgICAgICAgICAgIH1cbiAgICAgICAgICAgIGxldCBwYXJlbnRDbG9uZURhdGEgPSBBbHBpbmUubWVyZ2VQcm94aWVzKHBhcmVudE9mQ2xvbmUuX3hfZGF0YVN0YWNrKVxuICAgICAgICAgICAgbGV0IHN0YXRlUGF0aCA9IHBhcmVudENsb25lRGF0YS5zdGF0ZVBhdGg7XG4gICAgICAgICAgICBpZiAoc3RhdGVQYXRoID09PSB1bmRlZmluZWQgfHwgc3RhdGVQYXRoID09PSBudWxsKSB7XG4gICAgICAgICAgICAgICAgcmV0dXJuO1xuICAgICAgICAgICAgfVxuXG4gICAgICAgICAgICBjb25zdCBzaWJsaW5ncyA9IEFycmF5LmZyb20oY2xvbmUucGFyZW50Tm9kZS5jaGlsZHJlbik7XG4gICAgICAgICAgICBjb25zdCBwb3NpdGlvbiA9IHNpYmxpbmdzLmluZGV4T2YoY2xvbmUpO1xuXG4gICAgICAgICAgICBjbG9uZS5yZW1vdmUoKVxuXG5cbiAgICAgICAgICAgIGlmIChhbHBpbmVDbGlja0hhbmRsZXIgPT09IG51bGwgfHwgYWxwaW5lQ2xpY2tIYW5kbGVyID09PSB1bmRlZmluZWQgfHwgYWxwaW5lQ2xpY2tIYW5kbGVyID09PSAnJykge1xuICAgICAgICAgICAgICAgIGlmIChhY3Rpb25Bcmd1bWVudHMubGVuZ3RoID09PSAwKSB7XG4gICAgICAgICAgICAgICAgICAgIGFjdGlvbkFyZ3VtZW50cyA9IHt9XG4gICAgICAgICAgICAgICAgfVxuICAgICAgICAgICAgICAgIGFjdGlvbkFyZ3VtZW50cy5wYXRoID0gc3RhdGVQYXRoO1xuICAgICAgICAgICAgICAgIGFjdGlvbkFyZ3VtZW50cy5wb3NpdGlvbiA9IHBvc2l0aW9uO1xuXG4gICAgICAgICAgICAgICAgd2lyZS5tb3VudEFjdGlvbihhY3Rpb25OYW1lLCBhY3Rpb25Bcmd1bWVudHMsIGFjdGlvbkNvbnRleHQpO1xuICAgICAgICAgICAgICAgIHJldHVybjtcbiAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgY29uc3QgZHluYW1pY0FscGluZUNsaWNrSGFuZGxlciA9IG5ldyBGdW5jdGlvbihcInBhdGhcIiwgXCJwb3NpdGlvblwiLCBhbHBpbmVDbGlja0hhbmRsZXIpO1xuICAgICAgICAgICAgZHluYW1pY0FscGluZUNsaWNrSGFuZGxlcihzdGF0ZVBhdGgsIHBvc2l0aW9uKVxuICAgICAgICB9LFxuICAgIH1cbn1cbiJdLAogICJtYXBwaW5ncyI6ICI7QUFBZSxTQUFSLGVBQWdDLEVBQUMsT0FBTyxNQUFNLG9CQUFvQixZQUFZLGVBQWUsZ0JBQWUsR0FBRztBQUNsSCxTQUFPO0FBQUEsSUFDSDtBQUFBLElBQ0E7QUFBQSxJQUNBLE9BQU87QUFDSCxVQUFJLFNBQVMsS0FBSyxLQUFLO0FBQUEsUUFDbkIsZ0JBQWdCO0FBQUEsUUFDaEIsT0FBTztBQUFBLFVBQ0gsTUFBTTtBQUFBLFVBQ04sTUFBTTtBQUFBLFVBQ04sS0FBSztBQUFBLFFBQ1Q7QUFBQSxRQUNBLGVBQWU7QUFBQSxRQUNmLFdBQVc7QUFBQSxRQUNYLE1BQU07QUFBQSxRQUNOLE9BQU8sS0FBSztBQUFBLE1BQ2hCLENBQUM7QUFBQSxJQUNMO0FBQUEsSUFDQSxPQUFPLEtBQUs7QUFFUixlQUFTLHlCQUF5QixJQUFJO0FBQ2xDLFlBQUksZ0JBQWdCLEdBQUc7QUFFdkIsZUFBTyxpQkFBaUIsRUFBRSx5QkFBeUIsV0FBVztBQUMxRCxjQUFJLGNBQWMsYUFBYSxRQUFRLEdBQUc7QUFDdEMsbUJBQU87QUFBQSxVQUNYO0FBRUEsMEJBQWdCLGNBQWM7QUFBQSxRQUNsQztBQUVBLGVBQU87QUFBQSxNQUNYO0FBRUEsWUFBTSxRQUFRLElBQUk7QUFDbEIsVUFBSSxnQkFBZ0IseUJBQXlCLEtBQUs7QUFDbEQsVUFBSSxVQUFVLE1BQU07QUFDaEI7QUFBQSxNQUNKO0FBQ0EsVUFBSSxrQkFBa0IsT0FBTyxhQUFhLGNBQWMsWUFBWTtBQUNwRSxVQUFJLFlBQVksZ0JBQWdCO0FBQ2hDLFVBQUksY0FBYyxVQUFhLGNBQWMsTUFBTTtBQUMvQztBQUFBLE1BQ0o7QUFFQSxZQUFNLFdBQVcsTUFBTSxLQUFLLE1BQU0sV0FBVyxRQUFRO0FBQ3JELFlBQU0sV0FBVyxTQUFTLFFBQVEsS0FBSztBQUV2QyxZQUFNLE9BQU87QUFHYixVQUFJLHVCQUF1QixRQUFRLHVCQUF1QixVQUFhLHVCQUF1QixJQUFJO0FBQzlGLFlBQUksZ0JBQWdCLFdBQVcsR0FBRztBQUM5Qiw0QkFBa0IsQ0FBQztBQUFBLFFBQ3ZCO0FBQ0Esd0JBQWdCLE9BQU87QUFDdkIsd0JBQWdCLFdBQVc7QUFFM0IsYUFBSyxZQUFZLFlBQVksaUJBQWlCLGFBQWE7QUFDM0Q7QUFBQSxNQUNKO0FBRUEsWUFBTSw0QkFBNEIsSUFBSSxTQUFTLFFBQVEsWUFBWSxrQkFBa0I7QUFDckYsZ0NBQTBCLFdBQVcsUUFBUTtBQUFBLElBQ2pEO0FBQUEsRUFDSjtBQUNKOyIsCiAgIm5hbWVzIjogW10KfQo=
