<template>
  <div class="main-card card">
    <form @submit.prevent="acceptOffer">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div>
            <div class="alert alert-info" >
                <p class="font-weight-bold">
                    <strong>Congratulations!!!</strong><br/>
                    You have passed the cut off mark for entrance into ......({{data.school_choice_one.school_name}})<br/>

                    <strong>proceed to accepting the offer, then Print Admission Letter</strong> <br/>

                    Congratulations once again
                </p>
            
            </div>
            <input type="checkbox" name="check" id="check" v-model="accept"> <label for="check"> this Box means you have accepted this Offer </label>
          <div class="d-block text-right card-footer col-md-12">
            <button
              type="button"
              class="mr-2 btn btn-link btn-sm"
              @click="closeMe"
            >
              Cancel
            </button>
            <button type="submit" class="btn btn-primary btn-sm" :disabled="!accept">
              Accept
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
      details: false,
      accept:false,
    };
  },
  methods: {

    getDetails() {
      this.searchLoading = true;
    },

    closeMe(){
        this.$bvModal.hide('accept-offer')
    },

    acceptOffer(){
        this.loading = true;
        axios
          .post(route('admission.accept_offer'), this.data)
          .then((res) => {
            toastr.success("Successfully Accepted Offer");
            this.$bvModal.hide('accept-offer');
            this.$emit('offer_accepted')
          })
          .catch((err) => {
            toastr.info(err.response.data.message);
            this.payWithAutocredit(err.response.data.data)
          })
          .finally(() => { this.loading = false })
    }
 

  },
  mounted() {
  },
};
</script>

<style>
</style>
