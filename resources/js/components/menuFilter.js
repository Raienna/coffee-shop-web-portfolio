export default function menuFilter(menusData, categoriesData, initCategory = '', initSearch = '') {
    return {
        menus: menusData,
        categories: categoriesData,
        selectedCategory: initCategory,
        searchTerm: initSearch,

        init() {
            // data sudah di-set dari parameter, bisa pakai init() untuk side effect jika perlu
        },

        get filteredMenus() {
            return this.menus.filter(menu => {
                const matchCategory = this.selectedCategory
                    ? menu.category.uuid === this.selectedCategory
                    : true;

                const matchSearch = this.searchTerm
                    ? menu.name.toLowerCase().includes(this.searchTerm.toLowerCase())
                    : true;

                return matchCategory && matchSearch;
            });
        }
    }
}
