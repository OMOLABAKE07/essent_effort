<template>
  <div class="main-card card">
    <form @submit.prevent="setCutOffMark">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-12">
            <div class="alert alert-info">
              <h4>
                {{ current_data && current_data.school_name }}
              </h4>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Cut Off Mark</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="current_data.cutoff"
                required
              />
            </div>
            <small class="text-danger">{{ errorMsg.cutoff }}</small>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Quota</span>
              </div>
              <input
                type="number"
                class="form-control"
                v-model="current_data.quota"
                required
              />
            </div>
            <small class="text-danger">{{ errorMsg.quota }}</small>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Save</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import VueMask from "v-mask";
export default {
  props: {
    my_modal: Object,
    current_data: {},
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
  },
  data: () => ({
    errors: null,
    errorMsg: {},
    loading: false,
    loading_text: "",
    form: {},
  }),

  methods: {
    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("set-quota");
    },
    setCutOffMark() {
      this.loading = true;
      this.loading_text = "Saving Quota and Cut off mark. Please wait ...";

      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.applicable_schools.set_cutoff_and_quota"
          ),
          this.current_data
        )
        .then((res) => {
          toastr.success(res.data.message);
          eventBus.$emit("school-added-to-admission");
          this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_texr = "";
          this.getAllApplicableSchool();
        });
    },
  },

  mounted() {
    console.log(this.current_data);
  },
};
</script>

<style>
</style>
