export default function userForm() {
    return {
        showCreate:false,
        name:'',
        email:'',
        password:'',
        password_confirmation:'',
        openModal(){
            this.resetForm();
            this.showCreate = true;
        },
        resetForm(){
            this.name='';
            this.email='';
            this.password='';
            this.password_confirmation='';
        }
    }
}
