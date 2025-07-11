<template>
  <div class="main-card card">
    <form @submit.prevent="createAccount">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div>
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
                    <th>{{ details.lname+' '+details.fname+' '+details.lname }}</th>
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
              Update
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
    bece_id: Object,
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
      this.form.id = this.bece_id;
      axios
        .post(route("admission.client.ce.change_school"), this.form)
        .then((res) => {
          if(res.data.status){
            toastr["success"]("Account Created Successfully","Success");
            this.$emit('applicant-created')
            this.closeMe()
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
      this.my_modal.hide("change-school");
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
            this.$swal("Error", "Network Issue.Pls try again ", "error");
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
  },
};
</script>

<style>
</style>
