<template>
    <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="col-md-12 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="programme_id" @change="getClasses(programme_id)">
                        <option value="">--Select Programme--</option>
                        <option v-for="program in programmes" :key="program.id" :value="program.id">
                         {{program.name}}
                        </option>
                    </select>
                </div>
            </div>

            <div class="col-md-12 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select class="form-control custom-select" v-model="class_school_id">
                        <option value="">--Select Class--</option>
                        <option v-for="cl_sch in class_school" :key="cl_sch.id" :value="cl_sch.id">{{cl_sch.name}}{{cl_sch.armname}}</option>
                    </select>
                </div>
            </div>

        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm" @click="saveSelections()">Save</button>
        </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    props: {
        my_modal: Object,
        programmes: Object|Array,
        school_id: Number,
        user: String,
        sessTerm: Number
    },
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data () {
        return {
            regLoading : false,             //  variable to show and hide loader
            query:'',                       //  variable to hold text from search field
            st_active: Number,              //  variable to hold active session-term Id
            session_term:'',                //  variable to hold sessiom-term full details
            studyModes:{},                  //  variable to hold study modes from DB
            st_mod:'',                      //  variable to hold study mode Id
            class_desc:'',                  //  variable to hold class description Id
            class_school:'',                  //  variable to hold class description Id
            class_school_id:'',                  //  variable to hold class description Id
            prog_id:'',                     //  variable to hold programme Id
            students:{},                    //  variable to hold all students from the DB
            selectedStudent:[],             //  variable to hold selected students that was gotten through searching
            programme_id: '',
            payCategories: [],
            class_descriptions: {},
            getClassesLoading: false,
            selectedCat: ''
        }
    },
    methods: {
        //function to get active session term




      getClasses(id){
          this.getClassesLoading = true;
            let url = this.route('api.get_school_classes', {programme_id:id});
            axios.get(url)
            .then(res => {
                this.class_school = res.data.data;
                this.getClassesLoading = false;
            }).catch(err=>{
                this.getClassesLoading = false;
            })
        },




        // function to search students to be added to class (returns 5 at a time)
        searchStudent(filters = null, url = false){

            this.loading = true;
            let uri = url ? url : this.route("core.structure.registration.search_student");
            axios
                .post(uri, { filters: this.query, school_id:this.school_id })
                .then((res) => {
                    this.students = res.data;
                    this.students.forEach(student => {
                        if(student.mname == null){
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname   });
                        }     else{
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname   });
                        }
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Student']), "error");
                })
                this.students = [];
        },

        // function to search single student to be added to class
        searchedStudent(filters = null, url = false){
            this.loading = true;
            let uri = url ? url : this.route("registration.searched_student");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    res.data.forEach(student => {
                        if(student.mname == null){
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname   });
                        }     else{
                            Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname   });
                        }
                    });

                    // checks if the student has been selected already and shows an error alert if true
                    if (res.data[0]){
                        if(this.selectedStudent.length == 0) {
                            this.selectedStudent.push(res.data[0]);
                        } else {
                            let valObj = this.selectedStudent.filter(function(elem){
                                if(elem.id == res.data[0].id) return elem.id;
                            });

                            if(valObj.length > 0){
                                toastr['error']('Student added already', "error");
                            } else {
                                this.selectedStudent.push(res.data[0]);
                            }
                        }
                    }
                    this.query = '';
                    this.students = [];
                    this.loading = false
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Student']), "error");
                })
        },

        // function to add selected student to the list to be passed to the server for saving
        setCurrStudent(data){
            if(this.selectedStudent.length == 0) {
                this.selectedStudent.push(data);
            } else {
                // checks if the student has been selected already and shows an error alert if true
                let valObj = this.selectedStudent.filter(function(elem){
                    if(elem.id == data.id) return elem.id;
                });

                if(valObj.length > 0){
                    toastr['error']('Student added already', "error");
                } else {
                    this.selectedStudent.push(data);
                }
            }
            this.students = [];
            this.query = '';
        },

        // function to remove single student from the list before sending to the server for storage
        removeStudent(id){
            this.selectedStudent.splice(id, 1)
        },

        // function to pass selected student / set of students to the server for saving
        saveSelections(){
            this.regLoading = true;
            axios({
                method: 'post',
                url: this.route("core.structure.registration.change_student_class"),
                data: {
                    school_id: this.school_id,
                    classSchId: this.class_school_id,
                    progId: this.programme_id,
                    data: this.user,
                    sessTerm: this.sessTerm
                }
            })
            .then((res) => {
                this.regLoading = false;
                toastr.success("Operation Successful");
                this.$emit('students-class-changed', res.data);
                this.closeMe()
            })
            .catch((err) => {

              if(err.response.data.message) {
                  swal("Error", err.response.data.message, "error");
              }
              else {
                  swal("Error", this.getMessage('failedMessage'), "error");
              }

            })
        },

        // function to close modal
        closeMe() {
            this.my_modal.hide("change-class");
        },

    },

    mounted: function() {
    }
};
</script>

<style scoped>
    .img{
        width: 40px;
        height: 40px;
    }
    .closed-alert{
        display: none !important;
    }
</style>
