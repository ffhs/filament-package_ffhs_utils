export default function pathSelector({state, types, items, compactMode}) {
    return {
        state: state,
        types: types,

        selects: [],
        compactMode: compactMode,
        isCompacted: compactMode,      // aktueller Anzeigezustand
        manuallyExpanded: false,      // ob das kompakte Feld manuell wieder geöffnet wurde

        init() {
            if (['', undefined, null].includes(state.initialValue)) {
                this.selects = [{
                    options: Object.keys(this.items),
                    value: '',
                }];
                return;
            }

            this.selects = [];
            let loadPath = state.initialValue.split('.')
            loadPath.forEach((item, index) => {
                let current = this.getOptionsFromLevel(index);
                this.selects.push({
                    options: Object.keys(this.getOptionsFrom(current) || {}),
                    value: item,
                });
            })

            //When it needs an extra output
            let last = this.getOptionsFromLevel(loadPath.length)
            let options = Object.keys(this.getOptionsFrom(last) || {})

            if (options.length > 0) {
                this.selects.push({options: options, value: ''});
            }
        },

        get items() {
            if (typeof items !== 'function') {
                return items;
            }
            items.bind(this)
            return items();
        },

        async reloadOptions(index) {
            let current = this.getOptionsFromLevel(index)
            const options = this.getOptionsFrom(current);
            this.selects[index].options = Object.keys(options);
        },

        getOptionsFromLevel(level) {
            let current = this.items;

            for (let i = 0; i < level; i++) {
                const key = this.selects[i]?.value;
                if (!key || typeof current !== 'object') return null;

                const value = current[key];

                if (typeof value === 'string') {
                    if (this.types[value]) {
                        current = this.types[value];
                    } else {
                        return null;
                    }
                } else if (typeof value === 'object') {
                    current = value;
                } else {
                    return null;
                }
            }

            return current
        },

        onChange(level) {
            this.selects = this.selects.slice(0, level + 1);
            const path = this.selects.map(s => s.value).filter(Boolean);
            this.state = path.join('.');

            let current = this.getOptionsFromLevel(level + 1)
            if (current === null) return

            const nextOptions = this.getOptionsFrom(current);
            if (nextOptions && Object.keys(nextOptions).length > 0) {
                this.selects.push({options: Object.keys(nextOptions), value: ''});
            }
        },

        getOptionsFrom(value) {
            if (typeof value === 'string') {
                if (this.types[value]) {
                    return this.types[value];
                }
                return null;
            }
            if (typeof value === 'object') return value;
            return null;
        },

        lastNonEmptyValue() {
            for (let i = this.selects.length - 1; i >= 0; i--) {
                const val = this.selects[i]?.value;
                if (val !== '') return val;
            }
            return '';
        },

        handleBlur() { // Beim Weglicken schrumpft das Feld in die kompakte Ansicht
            setTimeout(() => {
                const stillInside = document.activeElement.closest('select');

                if (this.compactMode && !stillInside) {
                    this.isCompacted = true;
                    this.manuallyExpanded = false;
                }
            }, 100);
        },

        expandFromCompact() {
            this.isCompacted = false;
            this.manuallyExpanded = true;
        }
    };
}
