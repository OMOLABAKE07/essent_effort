<template>
<div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
     <form @submit.prevent="createTeacher" enctype="multipart/form-data">
      <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <ImageUpload @imgData="getDataImg($event)"  required/>
            </div>
            <div class="col-md-8">
                <div class="row">
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Staff (ID) No.</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.staff_id" :readonly="if_school_is_private" :required="if_school_is_private"/>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Surname</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.lname"  required/>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">First Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.fname"  required/>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Other Name</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.mname"  required/>
                        </div>
                    </div>
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Email</span>
                            </div>
                            <input type="email" class="form-control" v-model="form.email"  required/>
                        </div>
                        <small class="text-danger" v-if="errorMessage.email.length">{{errorMessage.email[0]}}</small>

                    </div>
                    <div class="col-md-12 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Phone</span>
                            </div>
                            <input type="text" class="form-control" v-model="form.phone"  required/>
                        </div>
                        <small class="text-danger" v-if="errorMessage.phone.length">{{errorMessage.phone[0]}}</small>
                    </div>

                    <div class="col-md-6 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Gender</span>
                            </div>
                            <select name="" class="form-control custom-select" required="" v-model="form.sex">
                            <option value="">--Select Gender--</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6 my-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Teacher's Type</span>
                            </div>
                            <select name="" class="form-control custom-select" required="" v-model="form.type">
                            <option value="">--Select User Type--</option>
                            <option value="teaching">Teaching</option>
                            <option value="non_teaching">Non Teaching</option>
                            </select>
                        </div>
                    </div>
                    
                </div>
            </div>
                
            </div>
        </div>
        <div class="row p-4">
            <!-- <div class="col-md-12"> -->
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Date Of First Appointment</span>
                        </div>
                        <input type="date" class="form-control" v-model="form.date_of_first_appointment" required />
                
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Employment Status</span>
                        </div>
                        <select name="" class="form-control custom-select" v-model="form.employment_status_id" required>
                            <option value="">--Select--</option>
                            <option v-for="emp in employement_status" :value="emp.id" :key="emp.id">{{ emp.name }}</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Grade</span>
                        </div>
                
                        <select name="" class="form-control custom-select" v-model="form.grade_id" required>
                            <option value="">--Select--</option>
                            <option v-for="(gr, i) in teachers_grade" :key="i" :value="gr.id">{{gr.name}}</option>
                
                        </select>
                
                    </div>
                </div>
                <div class="col-md-6 mt-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Specialization</span>
                        </div>
                
                        <select name="" class="form-control custom-select" v-model="form.specialization_id" required>
                            <option value="">--Select--</option>
                            <option v-for="(sp, i) in specializations" :key="i" :value="sp.id">{{sp.name}}</option>
                
                        </select>
                    </div>
                </div>
                <div class="col-md-12 mt-3 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Date posted to school</span>
                        </div>
                        <input type="date" class="form-control" v-model="form.date_posted_to_school" required />
                
                    </div>
                </div>
                <div class=" row ">
                    <div class="col-md-12 col-12 mt-1 mb-2">
                
                        <button type="button" @click="addSearchResult(searchInputs)" class="btn btn-primary btn-md float-right mr-2">
                            <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                            Add Qualifications
                        </button>
                
                    </div>
                    <div class="row col-md-12">
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <span class="hide_heading">Select Highest <br> Qualification</span>
                        </div>
                        <div class="col-md-2"></div>
                    </div>
                    <div class=" row col-md-12 col-12 mobile_resp" v-for="(inp, i) in searchInputs" :key="'inp' + i">
                        <div class="col-md-4 col-12 mb-3 mobile_padding">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Qualification</span>
                                </div>
                                <select name="" class="form-control custom-select" v-model="inp.qualification" :id="`search${i}`"
                                    @change="runProcess(i)" required>
                                    <option value="">--Select--</option>
                                    <option v-for="(qns, i) in qualifications" :key="i" :value="qns.id">{{qns.name}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4 col-12 mobile_padding">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Date</span>
                                </div>
                                <select name="" class="form-control custom-select" v-model="inp.qualification_date" required>
                                    <option value="">--Select Year--</option>
                                    <option v-for="(year, i) in years" :key="i" :value="year">{{year}}</option>
                                </select>
                
                                <!-- <input type="year" name="yearpicker" id="yearpicker" class="form-control" v-model="inp.qualification_date"  /> -->
                
                            </div>
                        </div>
                
                        <div class="col-md-2 col-12 text-center display">
                            <span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Highest Qualification</span>
                        </div>
                
                        <div class="col-md-2 col-12 mt-2 ml-4 mobile_padding1 ">
                
                            <input class="form-check-input highest_qualifications ml-2 mt-1" :id="'flexRadioDefault'+i" type="radio"
                                required name="flexRadioDefault" v-model="inp.is_highest" @click="runProcess(i)">
                        </div>
                        <div class="col-md-1 col-12 ml-1 mobile_padding2">
                            <button v-if="i > 0" type="button" @click="removeSearchResult(i, searchInputs)"
                                class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash">
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Major Subject</span>
                            </div>
                
                            <select name="" class="form-control custom-select" v-model="form.majorSubject" required>
                                <option value="">--Select--</option>
                                <option v-for="(sub, i) in teachers_subject" :key="i" :value="sub.id">{{sub.subject_name}}</option>
                
                            </select>
                
                        </div>
                    </div>
                    <div class="col-md-6 mt-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Minor Subject</span>
                            </div>
                
                            <select name="" class="form-control custom-select" v-model="form.minorSubject" required>
                                <option value="">--Select--</option>
                                <option v-for="(subj, i) in teachers_subject" :key="i" :value="subj.id">{{subj.subject_name}}</option>
                
                            </select>
                        </div>
                    </div>
                </div>
            <!-- </div> -->
        </div>
        <div class="d-block text-right card-footer">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button type="submit" class="btn btn-primary btn-sm">Create School Admin</button>
        </div>
    </form>
  </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import VueElementLoading from "vue-element-loading";


export default {
    components: {
    VueMask,
    ImageUpload,
    VueElementLoading,
  },
  props:{
      my_modal: Object,
      school: Object
  },
  data() {
      return {
        form: {},
        selected:{},
        lgas: [],
        sch_n: '',
        sts: false,
        loading:false,
        errorMessage:{phone:[], email:[]},
        employement_status:"",
        teachers_grade: "",
        specializations: [],
        searchInputs: null,
        qualifications: "",
        years: [],
        teachers_subject: "",


      }
  },
  computed :{
      if_school_is_private(){
          return this.school.school_category == 'private'? true : false
      }
  },
  methods: {
    createTeacher() {
        this.loading = true;
        let url = this.route("core.structure.school.admin.create",{school_id: this.school.schid});
        let form_data = new FormData;
        form_data.append('staff_id', this.form.staff_id);
        form_data.append('lname', this.form.lname);
        form_data.append('fname', this.form.fname);
        form_data.append('mname', this.form.mname);
        form_data.append('email', this.form.email);
        form_data.append('phone', this.form.phone);
        form_data.append('sex', this.form.sex);
        form_data.append('type', this.form.type);
        form_data.append('date_of_first_appointment', this.form.date_of_first_appointment);
        form_data.append('employment_status_id', this.form.employment_status_id);
        form_data.append('grade_id', this.form.grade_id);
        form_data.append('specialization_id', this.form.specialization_id);
        form_data.append('date_posted_to_school', this.form.date_posted_to_school);
        form_data.append('qualifications', JSON.stringify(this.searchInputs));
        form_data.append('major_subject', this.form.majorSubject);
        form_data.append('minor_subject', this.form.minorSubject);
        form_data.append('image', this.form.image);

        axios.post(url, form_data)
        .then(res => {
            this.loading = true;
            this.closeMe();
            toastr.success("School Admin created Successfully");
            this.$emit('school-admin-created')
        }).catch(err => {
            this.loading = true;
            if(err.response.status == 422) {
                if(err.response.data.errors.phone) {
                    this.errorMessage.phone=err.response.data.errors.phone
                }
                 if(err.response.data.errors.email) {
                    this.errorMessage.email=err.response.data.errors.email
                }
                
                return toastr.error(err.response.data.message);
            }
            toastr.error("Unable to create teacher");
        }).finally(() => {this.loading = false})
    },
    getDataImg(data){
        this.form.image = data;
    },
   
    closeMe() {
      this.my_modal.hide("create-new-school-admin");
    },

    fetch_employement_status() {

        this.loading = true;
        axios.get(this.route("employement"))
            .then(res => {
                this.employement_status = res.data
            }).catch(err => {
                toastr.error("Unable to fetch employement try again later");
            }).finally(() => this.loading = false);
    },

      get_teachers_grades() {

          this.loading = true;
          axios.get(this.route("teachers_grades"))
              .then(res => {
                  this.teachers_grade = res.data
              }).catch(err => {
                  toastr.error("Unable to fetch teachers grades, try again later");
              }).finally(() => this.loading = false);
      },

      fetch_specialization() {

          this.loading = true;
          axios.get(this.route("specializations"))
              .then(res => {
                  this.specializations = res.data
              }).catch(err => {
                  toastr.error("Unable to fetch specializations, try again later");
              }).finally(() => this.loading = false);
      },

      addSearchResult(searchInputs) {
          this.searchInputs.push({});
      },

      runProcess(ind) {
          this.searchInputs.forEach((item, i) => {
              this.searchInputs[i].is_highest = false;
          })

          this.searchInputs[ind].is_highest = true;
      },

      removeSearchResult(i) {
          this.searchInputs.splice(i, 1);
      },

      qualification() {

          this.loading = true;
          axios.get(this.route("qualification"))
              .then(res => {
                  this.qualifications = res.data
              }).catch(err => {
                  toastr.error("Unable to fetch qualification, try again later");
              }).finally(() => this.loading = false);
      },

      setYears() {
          let currentYear = new Date().getFullYear()
          let startYear = 1990
          while (startYear <= currentYear) {
              this.years.push(startYear++)
          };
      },

      get_teachers_subjects() {

          this.loading = true;
          axios.get(this.route("teachers_subjects"))
              .then(res => {
                  this.teachers_subject = res.data
              }).catch(err => {
                  toastr.error("Unable to fetch teachers subjects, try again later");
              }).finally(() => this.loading = false);
      }
    
  },
  mounted() {
      this.fetch_employement_status(),
      this.get_teachers_grades(),
      this.fetch_specialization(),
      this.searchInputs = [{ qualification: "", qualification_date: "" }],
      this.qualification(),
      this.setYears(),
      this.get_teachers_subjects()
      
  },
}
</script>

<style scoped>
.padding {
    padding-top: -10px;
}

.display {
    display: none;
}

@media only screen and (max-width: 850px) {
    .mobile_resp {
        padding-bottom: 35px;
    }

    .display {
        display: block;
        margin-left: 10px;
    }

    .mobile_padding {
        padding-bottom: 10px;
    }

    .mobile_padding1 {
        padding-bottom: 40px;
        display: flex;
        justify-content: center;
    }

    .mobile_padding2 {
        display: flex;
        justify-content: center;
        padding-left: 15px;
    }

    .hide_heading {
        display: none;
    }
}
</style>

