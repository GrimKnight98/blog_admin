export default function categorySelection() {
    return{
        search: '',
        selected: [],
        showCreate: false,
        toggleAll(sourceCheckbox){
            if (sourceCheckbox.checked) {
                this.selected = JSON.parse(sourceCheckbox.dataset.ids);
            } else {
                this.selected = [];
            }
        },
        isChecked(id){
            return this.selected.includes(id);
        },
        toggleOne(id){
            if (this.selected.includes(id)) {
                this.selected = this.selected.filter(i=>i !== id);
            } else {
                this.selected.push(id);
            }
        }
    }
}
