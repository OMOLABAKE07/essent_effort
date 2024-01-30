<template>
    <div>
        <div class="main-card card" id="mainid">
            <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                />
            <form @submit.prevent="createWard" enctype="multipart/form-data">
            <div class="card-body">
                <div class="d-flex mb-4">
                    <div class="">
                        <div class="p-md-3">
                           <img style="width:100%" height="120px"  :src="gd.image ? gd.image : 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png'" alt="" class="rounded" />
                        </div>   
                    </div>
                    <div class="p-md-3">
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Fullname Name</span>
                            </div>
                            <input type="text" class="form-control" :value="gd.lname + ' ' + gd.fname + ' ' + gd.mname" disabled />
                        </div>
                          <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Email Address</span>
                            </div>
                            <input type="text" class="form-control" :value="gd.email" disabled />
                        </div>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Phone number</span>
                            </div>
                            <input type="text" class="form-control" :value="gd.phone" disabled />
                        </div>
                    </div>
                </div>
                 <h4 class="text-muted">Search student</h4>
                  <div class="row mt-3" v-if="$page.props.auth.user.user_type_id == 1">
                        <div class="col-md-4 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                            <span class="input-group-text">School LGA</span>
                            </div>
                            <select
                            class="form-control custom-select"
                            v-model="filters.lga"
                            @change="getSchool(filters)"
                            >
                            <option value="">--Choose LGA--</option>
                            <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                            </select>
                        </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                <span class="input-group-text">School Category</span>
                                </div>
                                <select
                                class="form-control custom-select"
                                v-model="filters.school_type"
                                @change="getSchool(filters)"
                                
                                >
                                <option value="">--Choose --</option>
                                <option v-for="sch_t in school_type" :value="sch_t.id" :key="sch_t.id">{{sch_t.type}}</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4 mb-2">
                            <v-select label="school_name"  v-model="filters.school_id" :options="schools" @input="searchStudent"></v-select>
                        </div>
                 </div> 
                <div class="col-md-12 mb-3 mt-3 p-4 table-info w-100">
                    <input autocomplete="off" type="text" v-model="filters.search" @keyup="searchStudent"  
                        class="form-control input-circle-right" 
                        :disabled="school_id == ''"
                        placeholder="Search for Students..."
                    >
                    <div class="my-2 panel-footer bg-light" v-if="students.data.length" style="position:absolute; z-index:1000;">
                        <ul class="list-group">
                            <li v-for="(student, i) in students.data" :key="i" class="list-group-item" id="hover" @click="setCurrStudent(student)">
                                {{student.fullname + '  '+ ' - '+'  ' + '('+ student.userid + ')'}}
                            </li>
                        </ul>
                    </div>
                </div> 
                <div v-if="selectedStudent.length || gd.student.length" class=" col-12">
                    <h4 class="text-muted">Manage ward</h4>
                    <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                        <th width="8%">Photo</th>
                        <th width="12%">Student ID</th>
                        <th>Student Name</th>
                        <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(selected, index) in selectedStudent" :key="index + 2">
                        <td>
                            <div class="img mx-2">
                            <a href="" target="_blank"><img class="img-fluid rounded-circle" :src="selected.image" alt="Student Image"></a>
                            </div>
                        </td>
                        <td>
                            {{selected.userid}}
                        </td>
                        <td>
                            <div class="float-left">{{selected.fullname}}</div>
                        </td>
                        <td class="text-center">
                            <i class="text-danger fa fa-trash fa-1x" @click="removeStudent(index, false)" style="cursor:pointer;"></i> 
                        </td>
                        </tr>
                        <tr v-for="(stu, i) in gd.student" :key="i + 1">
                        <!-- <td>
                            {{i+1}}
                        </td> -->
                        <td>
                            <div class="img mx-2">
                            <a href="" target="_blank"><img class="img-fluid rounded-circle" :src="stu.image" alt="Student Image"></a>
                            </div>
                        </td>
                        <td>
                            {{stu.userid}}
                        </td>
                        <td>
                            <div class="float-left">{{ stu.lname + ' ' + stu.fname + ' ' + stu.mname}}</div>
                        </td>
                        <td class="text-center">
                            <i class="text-danger fa fa-trash fa-1x" @click="removeStudent(i, true, stu.student_id)" style="cursor:pointer;"></i> 
                        </td>
                        </tr>
                    </tbody>
                    </table>  
                </div>
                </div>
                <div v-if="duplicates.length" class="px-4">
                    <h4>Students  already exist for this parent</h4>
                    <div class="alert alert-warning shadow-sm">
                        <ul>
                            <li v-for="(dup, i) in duplicates" :key="i">
                                {{dup.lname + ' - ' + dup.mname}}
                            </li>
                        </ul>

                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm"   >Save</button>
                </div>
            </form>
        </div>
    </div>
</template>
<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import vSelect from 'vue-select';


export default {
    components: {
        toastr,
        VueElementLoading,
        'v-select': vSelect,
    },
    props:['my_modal', 'guardian', 'lgas', 'school_type'],
    data() {
        return {
            gd: this.guardian,
            loading: false,
            selectedStudent:[],
            students:{data:[]},
            query:'',
            school_id: '',
            schools: [],
            filters:{},
            duplicates: [],
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("attach-student");
        },
        createWard() {
            this.loading = true;
           let payload = {
               guardian_id: this.guardian.user_id,
               students: this.selectedStudent
           }
           let uri = this.route("core.users.parents.attach_student");
            axios
                .post(uri, { filters: payload })
                .then((res) => {
                    if (res.status == 207) {
                        toastr.error("Student already exist for this parent");
                       return  this.duplicates = res.data
                    } 
                    this.$emit('uploaded');
                    this.closeMe();
                })
                .catch((err) => {
                })
                .finally(() => {
                this.loading = false
                })
        },
        // function to search students to be added to class (returns 5 at a time)
        searchStudent(filters = null, url = false){
            
            this.loading = true;
            axios.post(this.route("core.users.students.paginated"),{filters:this.filters})
                .then((res) => {
                    this.students = res.data.data;
                  
                    this.students.data.forEach(student => {
                        if(student.mname == null){
                            student.fullname = student.lname + '  ' + student.fname
                        } else{
                            student.fullname = student.lname + '  ' + student.fname + '  ' + student.mname;
                        }           
                    });    
                })
                .catch((err) => {
                    toastr.error('Unable to fetch student record');
                }).finally( finished =>   this.loading = false)
                this.students.data = [];
                this.duplicates = [];
        },
         // function to add selected student to the list to be passed to the server for saving
        setCurrStudent(data){
            if(this.selectedStudent.length == 0) {
                this.selectedStudent.unshift(data);
            } else {
                // checks if the student has been selected already and shows an error alert if true
                let valObj = this.selectedStudent.filter(function(elem){
                    if(elem.user_id == data.user_id) return elem.id;
                });

                if(valObj.length > 0){
                    toastr['error']('Student added already', "error");
                } else {
                    this.selectedStudent.unshift(data);
                }
            }
            this.students.data = [];
            this.duplicates = [];
        },
          // function to remove single student from the list before sending to the server for storage
        removeStudent(index, status,id = null ){
            if (status) {
                this.$swal({
                    icon: "info",
                    title: "Remove student from parent ?  ",
                    text: "Are you sure you want to perform this operation?",
                    showCancelButton: true,
                    confirmButtonText: "Yes Continue!",
                    cancelButtonText: "No, Exit!",
                    cancelButtonColor: "#d92550",
                    showCloseButton: true,
                }).then((result) => {
                    if (result.value) {
                        let payload = {
                            g_id: this.guardian.user_id,
                            st_id: id
                        };
                      
                        this.loading = true;
                        axios
                            .post(this.route("core.users.parents.wards.delete_attached_parent"),payload)
                            .then((res) => {
                                if (res.status == '202') {
                                   this.gd.student.splice(index, 1);
                                    toastr.success("Student removed Successfully");
                                   return;
                                }
                                 toastr.error("Unable to  remove student");
                            })
                            .catch((err) => {
                               toastr.error("Network error, please try again ");

                            })
                            .finally(() => {
                                this.loading = false
                        });
                        
                    } else {
                        this.$swal("Cancelled", "Operation Cancelled", "info");
                    }
                });
            } else {
                 this.$swal({
                    icon: "info",
                    title: "Remove student from parent ?  ",
                    text: "Are you sure you want to perform this operation?",
                    showCancelButton: true,
                    confirmButtonText: "Yes Continue!",
                    cancelButtonText: "No, Exit!",
                    cancelButtonColor: "#d92550",
                    showCloseButton: true,
                }).then((result) => {
                    if (result.value) {
                      
                        this.loading = true;
                        this.selectedStudent.splice(index, 1);
                        this.loading = false;
                    } else {
                        this.$swal("Cancelled", "Operation Cancelled", "info");
                    }
                });
            }
          
        },
         showSchoolInfo(data) {
            this.sch_n = data.school_id.school_name;
            this.school_id = data.school_id.id;
            // this.sts  = true;
        },
        getSchool(filters=null){
            this.loading = true
            let uri = this.route('core.structure.school.get')
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                this.schools = res.data.data;
                })
                .catch((err) => {
                })
                .finally(() => {
                this.loading = false
                })
        },
    },
    mounted(){
        this.school_id = this.$page.props.auth.school.id ?? null
        this.filters.school_id =  this.$page.props.auth.school.id ?? null
    }
}
</script>