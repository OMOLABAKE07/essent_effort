<template>
    <div>
        <div class="main-card card">
            <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
            <form @submit.prevent="save" enctype="multipart/form-data">
                <div class="card-body">
                    <div v-if="students.length" class=" col-12">
                        <h4 class="text-muted" v-if="students.length > 1">List of Students</h4>
                        <h4 class="text-muted" v-else>Available student</h4>
                        <table class="mt-3 table table-sm table-striped table-bordered table-hover">
                            <thead>
                                <tr>
                                <th width="5%">#</th>
                                <th width="8%">Photo</th>
                                <th width="12%">Student ID</th>
                                <th>Student Name</th>
                                <th width="5%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(st, index) in students" :key="index">
                                <td>
                                    {{index+1}}
                                </td>
                                <td>
                                    <div class="img mx-2">
                                    <a href="" target="_blank"><img class="img-fluid rounded-circle" :src="st.image" alt="Student Image"></a>
                                    </div>
                                </td>
                                <td>
                                    {{st.userid}}
                                </td>
                                <td>
                                    <div class="float-left">{{st.fname + ' ' + st.lname + '' + st.mname}}</div>
                                </td>
                                <td class="text-center">
                                    <i class="text-danger fa fa-trash fa-1x" @click="removeStudent(index, st.id)" style="cursor:pointer;"></i> 
                                </td>
                                </tr>
                            </tbody>
                        </table>  
                    </div>
                    <div class="alert alert-info shadow-sm"  v-else>
                        <h4>Cant  find any associated student for this parent</h4>
                    </div>
                </div>
             
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"   >Update</button>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import vSelect from 'vue-select'

export default {
    components: {
        toastr,
        VueElementLoading,
        'v-select': vSelect,
    },
    props:['my_modal', 'guardian'],
    data() {
        return {
            gd: this.guardian,
            loading: false,
            students:[],
            removed_students: [],
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("manage-student");
        },
        getStudents() {
            this.loading = true;
            axios
                .get(this.route("core.users.parents.wards.get_associated_students", {id: this.gd.user_id}))
                .then((res) => {
                   this.students = res.data
                })
                .catch((err) => {
                    toastr.error("Unable to fetch data, network error")
                })
                .finally(() => {
                this.loading = false
                })
        },
       
        
        removeStudent(id, student_id){
            this.removed_students.push(student_id);
            this.loading = true;
            this.students.splice(id, 1)
            this.loading = false;
            toastr.info("Student removed temporarily, click update to save changes");

        },

        save() {
            this.loading = true;
            let payload = {
                parent_id: this.gd.user_id,
                students_ids: this.removed_students
            }
            axios
                .post(this.route("core.users.parents.wards.manage_attached_students"), payload)
                .then((res) => {
                    toastr.success("Students removed from parent");
                    this.closeMe();
                    this.$emit('updated');
                })
                .catch((err) => {
                    toastr.error("Unable to fetch data, network error")
                })
                .finally(() => {
                this.loading = false
                })
        }
        
       
    },
    mounted(){
        this.getStudents();

    }
}
</script>