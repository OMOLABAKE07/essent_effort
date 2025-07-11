<template>
  <div class="main-card card">
    <form @submit.prevent="changeSchool">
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
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School</span>
              </div>
              <select class="form-control custom-select" v-model="form.new_school_id">
                <option value="">-- choose --</option>
                <option :value="sch.id" v-for="sch in schools" :key="sch.id">{{sch.school_name}}</option>
              </select>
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
              Change School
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
    applicant_id : String,
    id : Number,
    data : Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      form_visibity: true,
      form: {},
      schools: {},
      errorMsg: ''
    };
  },
  methods: {
      getAvailableSchools(form_number){
      this.loading = true
      axios
        .get(route('admission.client.ce.available_schools', {form_number : form_number}))
        .then((res) => {
          this.schools = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
      });
    },
      changeSchool(){
         this.loading = true
          axios
          .post(route('admission.client.ce.change_schools', {form_number : this.data.form_number}), this.form)
          .then((res) => {
            toastr["success"]("School Changed Successfully", "Success");
            this.$emit('schoolChanged');
            this. closeMe(); 
          })
          .catch((err) => {
            this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => { this.loading = false })
      },
    closeMe() {
        this.my_modal.hide("change-school");
        },
    },
    mounted () {
      this.getAvailableSchools(this.data.form_number)
      this.form = this.data
    }

 
};
</script>

<style>
</style>
