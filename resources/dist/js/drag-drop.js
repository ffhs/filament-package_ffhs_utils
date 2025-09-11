// resources/js/components/drag-drop.js
function dragDropGroup({ group, canSort, state, statePath, wire }) {
  return {
    group,
    wire,
    state,
    statePath,
    sort: canSort,
    init() {
      const element = this.$el.querySelector(".drag-drop__fieldset");
      new Sortable(element, {
        forceFallback: true,
        fallbackOnBody: true,
        group,
        animation: 150,
        sort: canSort
      });
    }
  };
}
export {
  dragDropGroup as default
};
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsiLi4vLi4vanMvY29tcG9uZW50cy9kcmFnLWRyb3AuanMiXSwKICAic291cmNlc0NvbnRlbnQiOiBbImV4cG9ydCBkZWZhdWx0IGZ1bmN0aW9uIGRyYWdEcm9wR3JvdXAoe2dyb3VwLCBjYW5Tb3J0LCBzdGF0ZSwgc3RhdGVQYXRoLCB3aXJlLH0pIHtcbiAgICByZXR1cm4ge1xuICAgICAgICBncm91cDogZ3JvdXAsXG4gICAgICAgIHdpcmU6IHdpcmUsXG4gICAgICAgIHN0YXRlOiBzdGF0ZSxcbiAgICAgICAgc3RhdGVQYXRoOiBzdGF0ZVBhdGgsXG4gICAgICAgIHNvcnQ6IGNhblNvcnQsXG4gICAgICAgIGluaXQoKSB7XG4gICAgICAgICAgICBjb25zdCBlbGVtZW50ID0gdGhpcy4kZWwucXVlcnlTZWxlY3RvcignLmRyYWctZHJvcF9fZmllbGRzZXQnKTtcbiAgICAgICAgICAgIG5ldyBTb3J0YWJsZShlbGVtZW50LCB7XG4gICAgICAgICAgICAgICAgZm9yY2VGYWxsYmFjazogdHJ1ZSxcbiAgICAgICAgICAgICAgICBmYWxsYmFja09uQm9keTogdHJ1ZSxcbiAgICAgICAgICAgICAgICBncm91cDogZ3JvdXAsXG4gICAgICAgICAgICAgICAgYW5pbWF0aW9uOiAxNTAsXG4gICAgICAgICAgICAgICAgc29ydDogY2FuU29ydCxcbiAgICAgICAgICAgIH0pO1xuICAgICAgICB9XG4gICAgfVxufVxuIl0sCiAgIm1hcHBpbmdzIjogIjtBQUFlLFNBQVIsY0FBK0IsRUFBQyxPQUFPLFNBQVMsT0FBTyxXQUFXLEtBQUssR0FBRztBQUM3RSxTQUFPO0FBQUEsSUFDSDtBQUFBLElBQ0E7QUFBQSxJQUNBO0FBQUEsSUFDQTtBQUFBLElBQ0EsTUFBTTtBQUFBLElBQ04sT0FBTztBQUNILFlBQU0sVUFBVSxLQUFLLElBQUksY0FBYyxzQkFBc0I7QUFDN0QsVUFBSSxTQUFTLFNBQVM7QUFBQSxRQUNsQixlQUFlO0FBQUEsUUFDZixnQkFBZ0I7QUFBQSxRQUNoQjtBQUFBLFFBQ0EsV0FBVztBQUFBLFFBQ1gsTUFBTTtBQUFBLE1BQ1YsQ0FBQztBQUFBLElBQ0w7QUFBQSxFQUNKO0FBQ0o7IiwKICAibmFtZXMiOiBbXQp9Cg==
