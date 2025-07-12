<template>
    <div>
     <VueElementLoading :active="instLoading" spinner="line-scale" color="var(--primary)" />
     <form @submit.prevent="UpdateUser">
       <div class="row ">

        <div class="col-md-12" v-if="data.user_type.id == 7">
            <div class="alert alert-warning">
                <h6>Kindly provide a valid email as you will be required to validate your email</h6>
            </div>
        </div>

        <div class="col-md-6 mb-4" v-if="data.user_type.user_type_name == 'Student'">
            <div class="input-group">
            
            <div class="input-group-prepend">
                <span class="input-group-text" >LIN</span>
            </div>
                <input type="text"  class="form-control" v-model="form.userid" name="fname" :class="{ 'is-invalid': form.errors.has('fname') }" required />
                <has-error :form="form" field="fname"></has-error>
            </div>
        </div>
        <div class="col-md-6 mb-4" v-if="data.user_type.user_type_name == 'Teachers'">
            <div class="input-group">
            
                <div class="input-group-prepend">
                    <span class="input-group-text" >OG Number</span>
                </div>
                <input type="text"  class="form-control" v-model="form.userid" name="fname" :class="{ 'is-invalid': form.errors.has('fname') }" required />
                <has-error :form="form" field="fname"></has-error>
            </div>
        </div>
        <div v-if="data.user_type.id == 7">

        </div>

        <div class="col-md-6 mb-4" v-else>
            <div class="input-group">
            
                <div class="input-group-prepend">
                    <span class="input-group-text" >Staff ID</span>
                </div>
                <input type="text"  class="form-control" v-model="form.userid" name="fname" :class="{ 'is-invalid': form.errors.has('fname') }" required />
                <has-error :form="form" field="fname"></has-error>
            </div>
        </div>

        
            


        <div class="col-md-6 mb-4" v-if="data.user_type.id != 7">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">First Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.fname" name="fname" :class="{ 'is-invalid': form.errors.has('fname') }" required />
                <has-error :form="form" field="fname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 " v-if="data.user_type.id != 7">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Last Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.lname" name="lname" :class="{ 'is-invalid': form.errors.has('lname') }" required />
                <has-error :form="form" field="lname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 " v-if="data.user_type.id != 7">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Other Name</span>
            </div>
                <input type="text"  class="form-control" v-model="form.mname" name="mname" :class="{ 'is-invalid': form.errors.has('mname') }" required />
                <has-error :form="form" field="mname"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4" v-if="data.user_type.user_type_name != 'Student' && type != 'verify'">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Phone</span>
            </div>
                <input type="text"  class="form-control"  placeholder="08012345678" v-mask="'###########'" v-model="form.phone" name="phone" :class="{ 'is-invalid': form.errors.has('phone') }" required/>
                <has-error :form="form" field="phone"></has-error>
            </div>
        </div>

        <div class="col-md-6 mb-4 " v-if="data.user_type.id != 7">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Date Of Birth</span>
                </div>
                    <input type="date"  class="form-control" v-model="form.dob" required/>
                </div>
          </div>

        <div class="col-md-6 mb-4" v-if="data.user_type.id != 7">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> State of origin</span>
            </div>
                <select
                class="form-control custom-select"
                v-model="form.state_id"
                    @change="fetch_state_lga(form.state_id)"
                    required
                >
                
                <option value>-- Choose --</option>
                <option v-for="state in allStates" :key="state.id" :value="state.id">{{state.stname}}</option>
                </select>
            </div>
        </div>
        <div class="col-md-6 mb-4" v-if="data.user_type.id != 7">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> 
                    <span v-if="lgaLoading" class="fa fa-spinner fa-spin fa-1x"></span>
                    <span v-else>Local Govt.</span>
                </span>
            </div>
                <select class="form-control custom-select" v-model="form.lga_id" required>
                <option>-- Choose --</option>
                <option v-for="lga in state_lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                </select>
            </div>
        </div>
            
        <div :class="`${type == 'verify' ? 'col-md-12' : 'col-md-6'} mb-4`" v-if="data.user_type.user_type_name != 'Student'">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text"> Email</span>
            </div>
                 <input type="email"  class="form-control" v-model="form.email" name="email" :class="{ 'is-invalid': form.errors.has('email') }" required />
                 <has-error :form="form" field="email"></has-error>
            </div>
        </div>
        <div class="col-md-6 mb-3 " v-if="data.user_type.id != 7">
          <div class="input-group">
          <div class="input-group-prepend">
              <span class="input-group-text">Sex</span>
          </div>
              <select 
                    class="custom-select form-control" v-model="form.sex">
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
          </div>
        </div>
             
        <div class="row mb-4 p-3 " v-if="data.user_type.user_type_name == 'Teachers'">
            <div class="col-md-6 mb-2 pad_me_low2">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">Teacher's Type</span>
                </div>
                <select
                    name=""
                    class="form-control custom-select"
                    required=""
                    v-model="form.teacher.type"
                >
                    <option value="">--Select User Type--</option>
                    <option value="teaching">Teaching</option>
                    <option value="non_teaching">Non Teaching</option>
                </select>
            </div>
          </div>
          <div class="col-md-6 mb-2" v-if="data.user_type.user_type_name == 'Teachers'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Date Of First Appointment</span>
                  </div>
                  <input type="date" class="form-control" v-model="form.teacher.date_of_first_appointment"  required/>

              </div>
          </div>
          <div class="col-md-6 mt-3 mb-2" v-if="data.user_type.user_type_name == 'Teachers'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Employment Status</span>
                  </div>
                  <select name="" class="form-control custom-select"  v-model="form.teacher.employment_status_id" required>
                      <option value="">--Select--</option>
                      <option v-for="emp in employement_status" :value="emp.id" :key="emp.id">{{ emp.name }}</option>
                  </select>
              </div>
          </div> 
          <div class="col-md-6 mt-3 mb-2" v-if="data.user_type.user_type_name == 'Teachers'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Grade</span>
                  </div>
                  
                  <select name="" class="form-control custom-select"  v-model="form.teacher.grade_id" required>
                      <option value="">--Select--</option>
                      <option v-for="(gr, i) in teachers_grade" :key="i" :value="gr.id">{{gr.name}}</option>
                      
                  </select>
          
              </div>
          </div>
          <div class="col-md-6 mt-3" v-if="data.user_type.user_type_name == 'Teachers'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Specialization</span>
                  </div>
                  
                  <select name="" class="form-control custom-select"  v-model="form.teacher.specialization_id" required>
                      <option value="">--Select--</option>
                      <option v-for="(sp, i) in specializations" :key="i" :value="sp.id">{{sp.name}}</option>
                      
                  </select>
              </div>
          </div>
          <div class="col-md-6 mt-3 mb-3" v-if="data.user_type.user_type_name == 'Teachers'">
              <div class="input-group">
                  <div class="input-group-prepend">
                      <span class="input-group-text">Date posted to school</span>
                  </div>
                  <input type="date" class="form-control" v-model="form.teacher.date_posted_to_school" required />

              </div>
          </div>
          <div class=" row p-3">

                    
            <div class="col-md-12 col-12 mt-1 mb-2" v-if="data.user_type.user_type_name == 'Teachers'">

                <button
                    type="button"
                    @click="addSearchResult(searchInputs)"
                    class="btn btn-primary btn-md float-right mr-2 "
                >
                <i class="mdi mdi-plus-circle" aria-hidden="true"></i>
                Add Qualifications
                </button>

            </div>
            <div class="row col-md-12" v-if="data.user_type.user_type_name == 'Teachers'">
                <div class="col-md-8"></div>
                <div class="col-md-2">
                    <span class="hide_heading">Select Highest <br> Qualification</span>
                </div>
                <div class="col-md-2"></div>
            </div>
            <div class="row col-md-12 col-12 mobile_resp" v-if="searchInputs.length > 0 && data.user_type.user_type_name == 'Teachers'">
                <div class=" row col-md-12 col-12 mobile_resp" v-for="(inp, i) in searchInputs" :key="'inp' + i">
                    <div class="col-md-4 col-12 mb-3 mobile_padding">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Qualification</span>
                            </div>
                            <select name="" class="form-control custom-select"  v-model="inp.qualification" :id="`search${i}`" @change="runProcess(i)" required>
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
                            <select name="" class="form-control custom-select"  v-model="inp.qualification_date" required>
                                <option value="">--Select Year--</option> 
                                <option v-for="(year, i) in years" :key="i" :value="year">{{year}}</option>                           
                            </select>
                        
                            <!-- <input type="year" name="yearpicker" id="yearpicker" class="form-control" v-model="inp.qualification_date"  /> -->

                        </div>
                    </div>

                    <div class="col-md-2 col-12 text-center display">
                        <span> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Select Highest Qualification</span>
                    </div>

                    <div class="col-md-2 col-12 mt-2 ml-4 mobile_padding1 " >
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <input class="form-check-input centered mt-1 mobile_padding3" :id="'flexRadioDefault'+i" type="radio"  required
                            name="flexRadioDefault" :value="inp.is_highest" v-model="inp.is_highest" @click="runProcess(i)"
                        >
                    </div>
                    <div class="col-md-1 col-12 ml-4 mobile_padding2">
                        <button
                        v-if="i > 0"
                        type="button"
                        @click="removeSearchResult(i, searchInputs)"
                        class="d-block d-md-none d-lg-none btn btn-danger mt-1 fa fa-trash"
                        >
                        </button>
                    </div>
                </div>
            </div>

          </div>
            <div class="col-md-6 mt-3" v-if="data.user_type.user_type_name == 'Teachers'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Major Subject</span>
                    </div>
                    
                    <select name="" class="form-control custom-select"  v-model="form.teacher.major_subject_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(sub, i) in teachers_subject" :key="i" :value="sub.id">{{sub.subject_name}}</option>
                        
                    </select>
            
                </div>
            </div>
            <div class="col-md-6 mt-3" v-if="data.user_type.user_type_name == 'Teachers'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Minor Subject</span>
                    </div>
                    
                    <select name="" class="form-control custom-select"  v-model="form.teacher.minor_subject_id" required>
                        <option value="">--Select--</option>
                        <option v-for="(subj, i) in teachers_subject" :key="i" :value="subj.id">{{subj.subject_name}}</option>
                        
                    </select>
                </div>
            </div>
          </div>
        
      </div>
        <button type="button" class=" px-3 my-3 btn" @click="details_status = !details_status" v-if="data.user_type.id != 7">
          <span v-if="details_status == false">Show more details</span>
          <span v-if="details_status == true">Hide more details</span>
        </button>
        <div class="row px-3" v-show="details_status">
          <div class="col-md-6 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Religion</span>
                </div>
                <select name="" class="form-control custom-select"  v-model="form.religion">
                <option value="">--Select Religion--</option>
                <option value="Christianity">Christianity</option>
                <option value="Islam">Islam</option>
                <option value="Traditional">Traditional</option>
                <option value="others">Other</option>
                </select>
            </div>
          </div>
          
            
            <div class="col-md-6 mb-3">
                <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text"> Address</span>
                </div>
                    <textarea id class="form-control" v-model="form.address" name="address" :class="{ 'is-invalid': form.errors.has('address') }" ></textarea>
                    <has-error :form="form" field="address"></has-error>
                </div>
            </div> 
        </div>
      
        <div class="d-block text-right card-footer">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm">Save</button>
        </div>
      </form>



  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import { text } from '@fortawesome/fontawesome-svg-core';
export default {
  // props: {
  //   my_modal: Object,
  //   user:Object,
  // },
  components: {
    VueElementLoading,
  },
  layout: (h, page) => h(Main, [page]),
  props: ['my_modal', 'data', 'type'],
  data: function () {
    return {
      filter: {},
      allStates: [],
      state_lgas: [],
      PhoneNumber: '',
      details_status: false,
      form: new Form(
            this.data,
        ),
      instLoading:false,
      state_id:"",
      lga_id:"",
      employement_status:"",
      teachers_grade:"",
      specializations:"",
      searchInputs:[],
      teachers_subject:"",
      qualifications:"",
      years:[],
      lgaLoading: false

  }},

  methods: {

    setYears() {
        let currentYear = new Date().getFullYear()
        let startYear = 1980
        while(startYear <= currentYear){
            this.years.push(startYear++)
        };
    },

    addSearchResult(searchInputs) {
        this.searchInputs.push({});
    },
    runProcess(ind) {
        this.searchInputs.forEach((item, i) => {
            this.searchInputs[i].is_highest=false;
        })

        this.searchInputs[ind].is_highest=true;
    },

    removeSearchResult(i) {
        this.searchInputs.splice(i, 1);
    },

    UpdateUser () {
          this.instLoading = true;
          this.form.qualifications= JSON.stringify(this.searchInputs);
          this.form.post(this.route("updateUser"))
            .then(({ data }) => {
                this.$emit('update-user');
                this.instLoading = false;
                this.closeMe();
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
            })
            .catch((err) => {
                this.instLoading = false;
            })
    },
     closeMe() {
    //   this.$page.errors = {};
      this.my_modal.hide("edit-profile");
    },
      getAllStates() {
        this.instLoading = true;
        axios.get(this.route('api.states'))
        .then(res => {
            this.allStates = res.data
        }).catch(err => {
            toastr.error("Unable to fetch states, try again later");
        }).finally(() => this.instLoading = false);
    },
    fetch_state_lga(id) {
        this.lgaLoading = true;
        axios.get(this.route("api.lgas", {id: id}))
        .then(res => {
            this.state_lgas = res.data
        }).catch(err => {
            toastr.error("Unable to fetch lga, try again later");
        }).finally(() => this.lgaLoading = false);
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

   get_teachers_subjects() {
       
       this.loading = true;
       axios.get(this.route("teachers_subjects"))
       .then(res => {
           this.teachers_subject = res.data
           
       }).catch(err => {
           toastr.error("Unable to fetch teachers subjects, try again later");
       }).finally(() => this.loading = false);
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
   
  },
    mounted() {
        console.log(this.type);
        
    this.getAllStates(),
    this.fetch_employement_status(),
    this.get_teachers_grades(),
    this.fetch_specialization(),
    this.get_teachers_subjects(),
    this.qualification(),
    this.setYears(),
    this.searchInputs = [{qualification: "", qualification_date: ""}]
      if(this.form.teacher.teachers_qualification.length){
        this.searchInputs=this.form.teacher.teachers_qualification.map((el,i) =>{
            return {
                qualification:el.qualification_id,
                qualification_date:el.year,
                is_highest:el.is_highest =='yes'?true:false,
            }
        })
        let ind = this.searchInputs.map(el => el.is_highest).indexOf(true);
    //    this.runProcess(ind)



    } else {
    }

    this.form.state_id = this.data.lga.state_id
    
    this.fetch_state_lga(0)
  },
};
</script>

<style scoped>
  .padding{
     padding-top: -10px;
  }
 
  .display{
     display:none;
  }

  /* .centered{
       padding-left:40px; 
    } */

  
     @media only screen and (max-width: 850px){
     .mobile_resp{
         padding-bottom: 35px;
         padding-left: 35px;
     }

     
     .pad_me_low{
        padding-bottom: 25px;
     }

     .pad_me_low2{
        padding-bottom: 25px;
     }
 
     .display{

         display:block;
         
     }
     .mobile_padding{
         padding-bottom:10px;
         padding-top:20px;
     }
     .mobile_padding1{
         padding-bottom:40px;
         display:flex;
         justify-content: center;
     }
     .mobile_padding2{
         display:flex;
         justify-content: center;
         padding-left:15px;
     }
     /* .mobile_padding3{
        padding-right:30px;
     } */
 
     .hide_heading{
         display:none;
     }
  }
 </style>