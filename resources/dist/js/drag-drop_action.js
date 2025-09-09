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
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsiLi4vLi4vanMvY29tcG9uZW50cy9kcmFnLWRyb3BfYWN0aW9uLmpzIl0sCiAgInNvdXJjZXNDb250ZW50IjogWyJleHBvcnQgZGVmYXVsdCBmdW5jdGlvbiBkcmFnRHJvcEFjdGlvbih7Z3JvdXAsIHdpcmUsIGFscGluZUNsaWNrSGFuZGxlciwgYWN0aW9uTmFtZSwgYWN0aW9uQ29udGV4dCwgYWN0aW9uQXJndW1lbnRzfSkge1xuICAgIHJldHVybiB7XG4gICAgICAgIGdyb3VwOiBncm91cCxcbiAgICAgICAgd2lyZTogd2lyZSxcbiAgICAgICAgaW5pdCgpIHtcbiAgICAgICAgICAgIG5ldyBTb3J0YWJsZSh0aGlzLiRlbCwge1xuICAgICAgICAgICAgICAgIGZhbGxiYWNrT25Cb2R5OiB0cnVlLFxuICAgICAgICAgICAgICAgIGdyb3VwOiB7XG4gICAgICAgICAgICAgICAgICAgIG5hbWU6IGdyb3VwLFxuICAgICAgICAgICAgICAgICAgICBwdWxsOiAnY2xvbmUnLFxuICAgICAgICAgICAgICAgICAgICBwdXQ6IGZhbHNlXG4gICAgICAgICAgICAgICAgfSxcbiAgICAgICAgICAgICAgICBhbmltYXRpb246IDE1MCxcbiAgICAgICAgICAgICAgICBzb3J0OiBmYWxzZSxcbiAgICAgICAgICAgICAgICBvbkVuZDogdGhpcy5hY3Rpb24sXG4gICAgICAgICAgICB9KTtcbiAgICAgICAgfSxcbiAgICAgICAgYWN0aW9uKGV2dCkge1xuXG4gICAgICAgICAgICBmdW5jdGlvbiBnZXRQYXJlbnRBbHBpbmVDb21wb25lbnQoZWwpIHtcbiAgICAgICAgICAgICAgICBsZXQgY3VycmVudFBhcmVudCA9IGVsLnBhcmVudE5vZGU7XG5cbiAgICAgICAgICAgICAgICB3aGlsZSAoY3VycmVudFBhcmVudCAmJiAhKGN1cnJlbnRQYXJlbnQgaW5zdGFuY2VvZiBEb2N1bWVudCkpIHtcbiAgICAgICAgICAgICAgICAgICAgaWYgKGN1cnJlbnRQYXJlbnQuaGFzQXR0cmlidXRlKCd4LWRhdGEnKSkge1xuICAgICAgICAgICAgICAgICAgICAgICAgcmV0dXJuIGN1cnJlbnRQYXJlbnQ7XG4gICAgICAgICAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgICAgICAgICBjdXJyZW50UGFyZW50ID0gY3VycmVudFBhcmVudC5wYXJlbnROb2RlO1xuICAgICAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgICAgIHJldHVybiBudWxsO1xuICAgICAgICAgICAgfVxuXG4gICAgICAgICAgICBjb25zdCBjbG9uZSA9IGV2dC5pdGVtO1xuICAgICAgICAgICAgbGV0IHBhcmVudE9mQ2xvbmUgPSBnZXRQYXJlbnRBbHBpbmVDb21wb25lbnQoY2xvbmUpXG4gICAgICAgICAgICBpZiAoY2xvbmUgPT09IG51bGwpIHtcbiAgICAgICAgICAgICAgICByZXR1cm47XG4gICAgICAgICAgICB9XG4gICAgICAgICAgICBsZXQgcGFyZW50Q2xvbmVEYXRhID0gQWxwaW5lLm1lcmdlUHJveGllcyhwYXJlbnRPZkNsb25lLl94X2RhdGFTdGFjaylcbiAgICAgICAgICAgIGxldCBzdGF0ZVBhdGggPSBwYXJlbnRDbG9uZURhdGEuc3RhdGVQYXRoO1xuICAgICAgICAgICAgaWYgKHN0YXRlUGF0aCA9PT0gdW5kZWZpbmVkIHx8IHN0YXRlUGF0aCA9PT0gbnVsbCkge1xuICAgICAgICAgICAgICAgIHJldHVybjtcbiAgICAgICAgICAgIH1cblxuICAgICAgICAgICAgY29uc3Qgc2libGluZ3MgPSBBcnJheS5mcm9tKGNsb25lLnBhcmVudE5vZGUuY2hpbGRyZW4pO1xuICAgICAgICAgICAgY29uc3QgcG9zaXRpb24gPSBzaWJsaW5ncy5pbmRleE9mKGNsb25lKTtcblxuICAgICAgICAgICAgY2xvbmUucmVtb3ZlKClcblxuXG4gICAgICAgICAgICBpZiAoYWxwaW5lQ2xpY2tIYW5kbGVyID09PSBudWxsIHx8IGFscGluZUNsaWNrSGFuZGxlciA9PT0gdW5kZWZpbmVkIHx8IGFscGluZUNsaWNrSGFuZGxlciA9PT0gJycpIHtcbiAgICAgICAgICAgICAgICBpZiAoYWN0aW9uQXJndW1lbnRzLmxlbmd0aCA9PT0gMCkge1xuICAgICAgICAgICAgICAgICAgICBhY3Rpb25Bcmd1bWVudHMgPSB7fVxuICAgICAgICAgICAgICAgIH1cbiAgICAgICAgICAgICAgICBhY3Rpb25Bcmd1bWVudHMucGF0aCA9IHN0YXRlUGF0aDtcbiAgICAgICAgICAgICAgICBhY3Rpb25Bcmd1bWVudHMucG9zaXRpb24gPSBwb3NpdGlvbjtcblxuICAgICAgICAgICAgICAgIHdpcmUubW91bnRBY3Rpb24oYWN0aW9uTmFtZSwgYWN0aW9uQXJndW1lbnRzLCBhY3Rpb25Db250ZXh0KTtcbiAgICAgICAgICAgICAgICByZXR1cm47XG4gICAgICAgICAgICB9XG5cbiAgICAgICAgICAgIGNvbnN0IGR5bmFtaWNBbHBpbmVDbGlja0hhbmRsZXIgPSBuZXcgRnVuY3Rpb24oXCJwYXRoXCIsIFwicG9zaXRpb25cIiwgYWxwaW5lQ2xpY2tIYW5kbGVyKTtcbiAgICAgICAgICAgIGR5bmFtaWNBbHBpbmVDbGlja0hhbmRsZXIoc3RhdGVQYXRoLCBwb3NpdGlvbilcbiAgICAgICAgfSxcbiAgICB9XG59XG4iXSwKICAibWFwcGluZ3MiOiAiO0FBQWUsU0FBUixlQUFnQyxFQUFDLE9BQU8sTUFBTSxvQkFBb0IsWUFBWSxlQUFlLGdCQUFlLEdBQUc7QUFDbEgsU0FBTztBQUFBLElBQ0g7QUFBQSxJQUNBO0FBQUEsSUFDQSxPQUFPO0FBQ0gsVUFBSSxTQUFTLEtBQUssS0FBSztBQUFBLFFBQ25CLGdCQUFnQjtBQUFBLFFBQ2hCLE9BQU87QUFBQSxVQUNILE1BQU07QUFBQSxVQUNOLE1BQU07QUFBQSxVQUNOLEtBQUs7QUFBQSxRQUNUO0FBQUEsUUFDQSxXQUFXO0FBQUEsUUFDWCxNQUFNO0FBQUEsUUFDTixPQUFPLEtBQUs7QUFBQSxNQUNoQixDQUFDO0FBQUEsSUFDTDtBQUFBLElBQ0EsT0FBTyxLQUFLO0FBRVIsZUFBUyx5QkFBeUIsSUFBSTtBQUNsQyxZQUFJLGdCQUFnQixHQUFHO0FBRXZCLGVBQU8saUJBQWlCLEVBQUUseUJBQXlCLFdBQVc7QUFDMUQsY0FBSSxjQUFjLGFBQWEsUUFBUSxHQUFHO0FBQ3RDLG1CQUFPO0FBQUEsVUFDWDtBQUVBLDBCQUFnQixjQUFjO0FBQUEsUUFDbEM7QUFFQSxlQUFPO0FBQUEsTUFDWDtBQUVBLFlBQU0sUUFBUSxJQUFJO0FBQ2xCLFVBQUksZ0JBQWdCLHlCQUF5QixLQUFLO0FBQ2xELFVBQUksVUFBVSxNQUFNO0FBQ2hCO0FBQUEsTUFDSjtBQUNBLFVBQUksa0JBQWtCLE9BQU8sYUFBYSxjQUFjLFlBQVk7QUFDcEUsVUFBSSxZQUFZLGdCQUFnQjtBQUNoQyxVQUFJLGNBQWMsVUFBYSxjQUFjLE1BQU07QUFDL0M7QUFBQSxNQUNKO0FBRUEsWUFBTSxXQUFXLE1BQU0sS0FBSyxNQUFNLFdBQVcsUUFBUTtBQUNyRCxZQUFNLFdBQVcsU0FBUyxRQUFRLEtBQUs7QUFFdkMsWUFBTSxPQUFPO0FBR2IsVUFBSSx1QkFBdUIsUUFBUSx1QkFBdUIsVUFBYSx1QkFBdUIsSUFBSTtBQUM5RixZQUFJLGdCQUFnQixXQUFXLEdBQUc7QUFDOUIsNEJBQWtCLENBQUM7QUFBQSxRQUN2QjtBQUNBLHdCQUFnQixPQUFPO0FBQ3ZCLHdCQUFnQixXQUFXO0FBRTNCLGFBQUssWUFBWSxZQUFZLGlCQUFpQixhQUFhO0FBQzNEO0FBQUEsTUFDSjtBQUVBLFlBQU0sNEJBQTRCLElBQUksU0FBUyxRQUFRLFlBQVksa0JBQWtCO0FBQ3JGLGdDQUEwQixXQUFXLFFBQVE7QUFBQSxJQUNqRDtBQUFBLEVBQ0o7QUFDSjsiLAogICJuYW1lcyI6IFtdCn0K
