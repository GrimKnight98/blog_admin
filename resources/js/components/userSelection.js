export default function userSelection() {
    return{
        search: '',
        selected: [],
        showModal: false,
        selectedUser: null, // 👈 aquí guardamos el usuario actual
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
        },
        // 👇 nueva función para abrir el modal con datos
        openUser(user) {
            this.selectedUser = user;
            this.showModal = true;
        }

    }
}
