<template>
    <div ref="parentElement">
        <span>{{ fieldValue + ' ' }}</span>
        <button
            v-show="localCategories.length"
            class="btn btn-link p-0"
            @click.stop="toggleRootCategory"
            :aria-expanded="rootExpanded ? 'true' : 'false'"
        >
            <svg v-if="rootExpanded"
                 xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor"
                 width="14"
                 height="14"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 10l7-7m0 0l7 7m-7-7v18"
                />
            </svg>
            <svg v-else
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                width="14"
                height="14"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M19 14l-7 7m0 0l-7-7m7 7V3"
                />
            </svg>
        </button>

        <transition name="slide" @before-enter="beforeEnter" @enter="enter" @leave="leave">
            <ul v-if="rootExpanded" class="category-list" ref="categoryElement">
                <li v-for="(category, index) in localCategories" :key="index" class="category-item" @click.stop="categoryDetailsClick(category.id)">
                    <div class="category">
                        <div>
                            {{ getCount(category.depth) }}{{ category.name }}
                            <button
                                v-if="category.children && category.children.length"
                                class="btn btn-link p-0"
                                @click.stop="toggleCategory(index)"
                                :aria-expanded="category.expanded ? 'true' : 'false'"
                            >
                                <svg v-if="category.expanded"
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     width="14"
                                     height="14"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 10l7-7m0 0l7 7m-7-7v18"
                                    />
                                </svg>
                                <svg v-else
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke="currentColor"
                                     width="14"
                                     height="14"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M19 14l-7 7m0 0l-7-7m7 7V3"
                                    />
                                </svg>
                            </button>
                        </div>
<!--                        <div class="category-options">-->
<!--                            <div @click.stop="categoryDetailsClick(category.id)">-->
<!--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>-->
<!--                            </div>-->
<!--                            <div @click.stop="categoryEditClick(category.id)">-->
<!--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"></path></svg>-->
<!--                            </div>-->
<!--                            <div @click.stop="categoryDeleteClick(category.id)">-->
<!--                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"></path></svg>-->
<!--                            </div>-->
<!--                        </div>-->
                    </div>

                    <transition name="slide" @before-enter="beforeEnterChild" @enter="enterChild" @leave="leaveChild">
                        <ul v-if="category.expanded" class="category-list">
                            <child-categories
                                v-if="category.children && category.children.length"
                                :categories="category.children"
                            ></child-categories>
                        </ul>
                    </transition>
                </li>
            </ul>
        </transition>
    </div>
</template>

<script>
import ChildCategories from './ChildCategories.vue';

export default {
    props: ['resourceName', 'field'],
    components: {
        'child-categories': ChildCategories
    },
    data() {
        return {
            rootExpanded: false,
            localCategories: this.initializeCategories(this.field.value.children),
            url: 'https://dev.example.com/'
        };
    },
    methods: {
        initializeCategories(categories) {
            return categories.map(category => ({
                ...category,
                expanded: false
            }));
        },
        toggleRootCategory() {
            this.rootExpanded = !this.rootExpanded;
        },
        toggleCategory(index) {
            this.localCategories[index].expanded = !this.localCategories[index].expanded;
        },
        beforeEnter(el) {

            el.style.opacity = '0';
            el.style.overflow = 'hidden';
        },
        enter(el) {
            if(this.localCategories.length ===1) {
                el.style.height = el.scrollHeight + this.localCategories.length*20 +'px';

            }
            else {
                el.style.height = el.scrollHeight + (this.localCategories.length - 1) * 20 + 'px';

            }

            el.style.opacity = '1';
            el.style.overflow = 'hidden';
            this.$nextTick(() => {
            });
        },
        leave(el) {
            const parentElement = this.$refs.parentElement;
            el.style.height = el.scrollHeight + 'px';
            el.style.opacity = '1';
            el.style.overflow = 'hidden';
            this.$nextTick(() => {
                setTimeout(() => {
                    el.style.height = '0';
                    el.style.opacity = '0';
                    el.style.height = 'auto';
                    parentElement.style.height = 'auto';
                }, 300);
            });
        },
        beforeEnterChild(el) {
            el.style.height = '0';
            el.style.opacity = '0';
            el.style.overflow = 'hidden';
        },
        enterChild(el) {
            const parentElement = this.$refs.parentElement;
            const categoryElement = this.$refs.categoryElement;
            const childHeight = el.scrollHeight;
            el.style.height = childHeight + 'px';
            el.style.opacity = '1';
            el.style.overflow = 'hidden';
            parentElement.style.height = categoryElement.scrollHeight + el.scrollHeight +'px';
            categoryElement.style.height = categoryElement.scrollHeight + el.scrollHeight +'px';
        },
        leaveChild(el) {
            const parentElement = this.$refs.parentElement;
            const categoryElement = this.$refs.categoryElement;
            const childHeight = el.scrollHeight;
            el.style.height = childHeight + 'px';
            el.style.opacity = '1';
            el.style.overflow = 'hidden';

            this.$nextTick(() => {
                    el.style.height = '0';
                    el.style.opacity = '0';
            });
            parentElement.style.height = parentElement.scrollHeight - el.scrollHeight +'px';
            categoryElement.style.height = categoryElement.scrollHeight - el.scrollHeight +'px';
        },
        categoryDetailsClick(id) {
            window.location.href = this.url + 'admin/resources/categories/' + id;
        },
        categoryEditClick(id) {
            window.location.href = this.url + 'admin/resources/categories/' + id + '/edit';
        },
        categoryDeleteClick(id){
            window.location.href = this.url +'admin/category/delete/' + id;
        },
        getCount(depth) {
            return '-'.repeat(depth);
        }
    },
    computed: {
        fieldValue() {
            return this.field.displayedAs || this.field.value.name;
        }
    },

};
</script>

<style scoped>
.slide-enter-active, .slide-leave-active {
    transition: height 0.3s ease, opacity 0.3s ease;
}

.slide-enter, .slide-leave-to {
    height: 0;
    opacity: 0;
}

.category-list {
    padding: 0;
    margin: 0;
    list-style: none;
    overflow: hidden;
}
 .category {
     display:flex;
     justify-content: space-between;
 }
.category-options {
    align-items: center;
    display: flex;
    gap: 5px;
}
</style>
