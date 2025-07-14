<template>
  <div class="main-card card">
    <form @submit.prevent="createAccount">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="alert alert-danger" v-if="errorMsg != ''">
          <h6>{{errorMsg}}</h6>
        </div>

        <div class="row">
            <div class="col-md-4 text-center alert alert-info">
                <div>
                    <h5>Are you a student of any private schools in Ogun state ?</h5>
                    <input type="radio" name="form_status" id="" v-model="form.ogun_private">
                </div>
            </div>
            <div class="col-md-4  text-center alert alert-info">
                <div>
                    <h5>Are you a student of any public schools in Ogun state ?</h5>
                    <input type="radio" name="form_status" id="" v-model="form.ogun_public">
                </div>
            </div>
            <div class="col-md-4  text-center alert alert-info">
                <div>
                    <h5>Are you an External  Student ?</h5>
                    <input type="radio" name="form_status" v-model="form.external" id="">
                </div>
            </div>
        </div>

        <div style="padding: 0.75rem 1.25rem;" v-if="form.ogun_public">
          <p>Please enter your Learner's Id</p>
          <div class="alert alert-info" >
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
              </div>
          </div>
           <div class="d-block border-0 text-right card-footer col-md-12">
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

        <div class="row" v-if="form.ogun_private">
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

        <div class="row" v-if="form.external">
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
    data: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {
        lname: "",
        mname: "",
        fname: "",
        gender: "",
        dob: "",
        admission_id: "",
        admYear: '',
      },
      errorMsg: ''
    };
  },
  methods: {
    createAccount() {
      this.loading = true;
      this.form.admission = this.data;
      this.form.apptype_name = this.data.apptype_name;
      axios
        .post(route("admission.create_application"), this.form)
        .then((res) => {
          if(res.data.status){
            toastr["success"]("Account Created Successfully","Success");
            this.$inertia.visit('/admission/applicants/'+this.data.id, {
              method: 'get',
              data: {id: res.data.data.id},
              replace: false,
              preserveState: false,
              preserveScroll: false,
              only: []
            })
          }else{
            this.errorMsg = res.data.message;
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        })
    },

    closeMe() {
      this.my_modal.hide("create-card");
    },

    getActiveExam() {
      this.loading = true;
      axios
        .get(route("api.active_ce_exam"))
        .then((res) => {
          if (res.data.status) {
            this.form.admission_id = res.data.data.id;
          } else {
            this.form_visibity = false;
            this.$swal("Error", res.data.message, "error");
          }
        })
        .catch((err) => {
          this.form_visibity = false;
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => (this.loading = false));
    },
  },
  mounted() {
    // console.log(this.data.id)
    // this.getActiveExam();
  },
};
</script>

<style>
</style>
