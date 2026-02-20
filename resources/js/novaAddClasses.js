Nova.bootingCallbacks.unshift(app => {
    app.componentProxy = app.component;
    app.component = function (name, component) {
        if (component) component.name ??= name;
        return app.componentProxy(name, component);
    }
    let mixin = {
        mounted() {
            this.setThemingClasses();
        },
        methods: {
            setThemingClasses() {
                if (this.$el && this.$el.classList !== undefined && Nova?.appConfig?.theming) {
                    const themeConfig = Nova.appConfig.theming;
                    if (themeConfig.component === true) this.addThemingClass(this.$options?.name, themeConfig.prefix?.component ?? `component-`);
                    if (themeConfig.field === true) this.addThemingClass(this.$props?.field?.attribute, themeConfig.prefix?.field ?? `field-`);
                    if (themeConfig.resource === true) this.addThemingClass(this.$props?.resourceName, themeConfig.prefix?.resource ?? `resource-`);
                    if (themeConfig.flexGroup === true) this.addThemingClass(this.$props?.group?.name, themeConfig.prefix?.flexGroup ?? `flex-group-`);
                    if (themeConfig.panel === true) this.addThemingClass(this.$props?.panel?.name, themeConfig.prefix?.panel ?? `panel-`)
                }

                if (this.$props.panel !== undefined && this.$props.panel.addClass !== undefined) {
                    this.addThemingClass(this.$props.panel.addClass)
                }

                if (this.$props.field !== undefined && this.$props.field.addClass !== undefined) {
                    this.addThemingClass(this.$props.field.addClass)
                }
            },
            addThemingClass(cssClass, prefix = '') {
                if (cssClass) {
                    const classArray = cssClass.split(" ");
                    for (let i = 0; i < classArray.length; i++) {
                        const className = classArray[i].replace(/([a-z0-9])([A-Z])/g, '$1-$2').toLowerCase();
                        if (!this.$el.classList.contains(className)) {
                            this.$el.classList.add(`${prefix}${className}`);
                        }
                    }
                }
            }
        }
    }
    app.mixin(mixin);
})
