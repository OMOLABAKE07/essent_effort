<template>
  <div class="main-card card">
    <form @submit.prevent="createAccount"  v-if="form_visibity">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="alert alert-info">
          <div class="row">
            <div class="col-6">
              <p class="font-weight-bold">What is your Current School category in Ogun State?</p>
            </div>
            <div class="col-6 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Present School</span>
                </div>
                <select class="form-control custom-select" v-model="present_school" @change="clearDetails">
                  <option value="">-- choose --</option>
                  <option value="public">From Private/Public Schools Within State</option>
                  <!-- <option value="private">From Private Schools In Ogun State</option> -->
                  <option value="others">From Schools Outside State</option>
                </select>
              </div>
            </div>
          </div>
        </div>
        
        <div class="" v-if="present_school == 'public'">
          <div class="alert alert-info" >
           <p class="font-weight-bold">Please enter your Learner's Id</p>
            <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Learners Id</span>
                </div>
                <input
                  type="text"
                  class="form-control"
                  v-model="form.learners_id"
                  required
                />
                <div class="input-group-append">
                  <button class="btn btn-primary" v-if="searchLoading" type="button" >
                  <span class="fa fa-spinner fa-spin"></span>
                  </button>
                  <button class="btn btn-primary" type="button" v-else @click.prevent="getDetails(form.learners_id)">Search</button>
                </div>
              </div>
          </div>

          <div v-if="details">
            <div class="row">
              <div class="col-md-3">
                <img :src="details.image" alt="" class="w-100">
              </div>
              <div class="col-md-9">
                <table class="table table-bordered table-sm">
                  <tr>
                    <th>Fullname</th>
                    <th>{{ details.lname+' '+details.fname+' '+details.mname }}</th>
                  </tr>
                  <tr>
                    <th>Date of Birth </th>
                    <th>{{ details.dob }}</th>
                  </tr>
                  <tr>
                    <th>Address</th>
                    <th>{{ details.address }}</th>
                  </tr>
                  <tr>
                    <th>School Name</th>
                    <th>{{ details.school_name }}</th>
                  </tr>
                  <tr>
                    <th>Gender</th>
                    <th>{{ details.sex }}</th>
                  </tr>
                </table>

              </div>
              <div class="col-12 my-2">
                <span class="mr-3 font-weight-bold">Please Confirm your details before you create an account</span> 
                <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click.prevent="clearDetails"
            >
              No
            </button>
            <button type="button" class="btn btn-primary btn-sm" @click.prevent="confirmDetails">
              Yes it's me
            </button>
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer col-md-12">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm"  v-if="confirm">
              Create Account
            </button>
          </div>
        </div>
        
        <!-- <div class="row" v-if="present_school == 'private'">
           <div class="col-md-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">LGA</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.lga"
                @change="
                  getPrimarySchools(form.lga)
                "
              >
                <option value="">-- choose one --</option>
                <option
                  v-for="(lg, index) in localGovt"
                  :key="index"
                  :value="lg.id"
                >
                  {{ lg.lganame }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="form.sch_details"
                @change="getSchDetails(form.sch_details)"
              >
                <option value="">-- choose one --</option>
                <option
                  v-for="(sch, index) in schools"
                  :key="index+'w'"
                  :value="sch"
                >
                  {{ sch.school_name }}
                </option>
              </select>
            </div>
          </div>
          
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Surname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">First Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.fname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Middle Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.mname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Gender</span>
              </div>
              <select class="form-control custom-select" v-model="form.gender">
                <option value="">-- choose --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date of Birth</span>
              </div>
              <input
                type="date"
                class="form-control"
                v-model="form.dob"
                required
              />
            </div>
          </div>
          <div class="d-block text-right card-footer col-md-12">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Create Account
            </button>
          </div>
        </div> -->

        <div class="row" v-if="present_school == 'others'">
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.prev_sch_name"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Address</span>
              </div>
              <textarea name="" class="form-control"  v-model="form.prev_sch_address"
                required></textarea>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Surname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.lname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">First Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.fname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Middle Name</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="form.mname"
                required
              />
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Gender</span>
              </div>
              <select class="form-control custom-select" v-model="form.gender">
                <option value="">-- choose --</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
              </select>
            </div>
          </div>
          <div class="col-md-6 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Date of Birth</span>
              </div>
              <input
                type="date"
                class="form-control"
                v-model="form.dob"
                required
              />
            </div>
          </div>
          <div class="d-block text-right card-footer col-md-12">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm">
              Create Account
            </button>
          </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    admission: {},
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      searchLoading: false,
      tableStatus: false,
      confirm: false,
      localGovt: {},
      present_school: {},
      schools: {},
      form: {
        lname: "",
        mname: "",
        fname: "",
        gender: "",
        dob: "",
        image: "",
        admission_id: "",
        address: "",
        prev_sch_id: "",
        type: 'ce',
        admYear: '',
      },
      errorMsg: '',
      details: false
    };
  },
  methods: {
    createAccount() {
      this.loading = true;
      this.form.admSession = this.$page.props.active_session.id;
      axios
        .post(route("admission.client.ce.create_application"), this.form)
        .then((res) => {
          if(res.data.status){
            toastr["success"]("Account Created Successfully","Success");
            this.closeMe()
            this.$emit('applicant-created')
          }else{
            this.errorMsg = res.data.message;
          }
        })
        .catch((err) => {
          this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        })
    },

    closeMe() {
      this.my_modal.hide("create-card");
    },
    
    clearDetails() {
      
      this.details = false;
      this.confirm = false;
      this.form.lname = null;
      this.form.mname = null;
      this.form.fname = null;
      this.form.gender = null;
      this.form.dob = null;
      this.form.image = null;
      this.form.admission_id = this.admission_id;
      this.form.address = null;
      this.form.prev_sch_name = null;
      this.form.prev_sch_id = null;
      this.form.prev_sch_lga_id = null;
      this.form.prev_sch_head_teacher = null;
      this.form.prev_sch_address = null;
      this.form.prev_sch_category = null;
    },

    confirmDetails() {
      this.confirm = true;
    },

    getSchDetails(sch) {
      this.form.prev_sch_id = sch.id;
      this.form.prev_sch_name = sch.school_name;
      this.form.prev_sch_address = sch.address;
      this.form.prev_sch_category = sch.school_category;
    },
    fetchMoestLgas() {
      let url = this.route('api.get_moest_lga')
      axios.get(url).then((res) => {
        this.localGovt = res.data
      })
    },

    getDetails(leaners_id) {
      this.searchLoading = true;
  
      axios
          .get(route('admission.getApplicantDetails', {leaners_id : leaners_id}))
          .then((res) => {
            if(res.data){
              this.details = res.data;
              this.form.lname = res.data.lname;
              this.form.mname = res.data.mname;
              this.form.fname = res.data.fname;
              this.form.gender = res.data.sex;
              this.form.dob = res.data.dob;
              this.form.image = res.data.image;
              this.form.admission_id = this.admission_id;
              this.form.address = res.data.address;
              this.form.prev_sch_name = res.data.school_name;
              this.form.prev_sch_id = res.data.school_id;
              this.form.prev_sch_lga_id = res.data.state_lga_id;
              this.form.prev_sch_head_teacher = res.data.prev_sch_head_teacher;
              this.form.prev_sch_address = res.data.school_address;
              this.form.prev_sch_category = res.data.school_category;
              this.form.type = 'Screening Test';
            }
            else
             toastr.error("User with the id "+leaners_id+" does not exist","Ooops!!!");


            this.searchLoading = false;
          })
          .catch((err) => {
            this.details = false;
            this.$swal("Error", "User with the id "+leaners_id+" does not exist, double check the leaner ID is correct and follow up with your school to confirm the LIN is synced on OGSERA", "error");
          })
          .finally(() => {
             this.searchLoading = false;
            })
    },
    getPrimarySchools(lga_id) {
      this.loading = true
      let uri = this.route('core.structure.school.primary', { lga_id, school_type_id:1 })
      axios
        .post(uri)
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data
          }
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },

  },
  mounted() {
    if(this.admission.apply_status == 'active'){
      this.form_visibity = true;
      this.form.admission_id = this.admission.id;
    }else{
       this.form_visibity = false;
            this.$swal("Error", "Admission is closed", "error");
    }
    this.form.admission = this.admission;
    this.fetchMoestLgas();

  },
};
</script>

<style>
</style>
