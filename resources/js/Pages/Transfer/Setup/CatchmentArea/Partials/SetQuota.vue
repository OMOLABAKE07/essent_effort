<template>
  <div class="main-card card">
    <form @submit.prevent="setPlacementQuota">
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="card-body">
        <div class="row">
          <div class="col-md-12 mb-3">
            <div class="alert alert-info">
              <p>
                Set placement Quota of
                {{ current[1].session.session_name }} academic session for
                {{ current[0].school_name }}
              </p>
            </div>
          </div>
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Placable Quota</span>
              </div>
              <input
                type="number"
                min="0"
                class="form-control"
                v-model="form.quota"
              />
            </div>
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
    current: Array,
  },
  components: {
    VueMask,
    VueElementLoading,
    toastr,
  },
  data: () => ({
    form: {},
    sessions: {},
    errors: null,
    loading: false,
    loading_text: "",
    session_data: {},
  }),

  methods: {
    setPlacementQuota() {
      this.loading = true;
      this.loading_text = "Setting placement quota . Please with...";
      this.form.session_id = this.current[1].session.id;
      this.form.school_id = this.current[0].id;
      axios
        .post(
          route(
            "learners_enrollment.learner_placement.admin.catchment_area.set_quota"
          ),
          this.form
        )
        .then((res) => {
          toastr.success(res.data.message);
          this.$emit("created");
          this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    closeMe() {
      this.$page.errors = {};
      this.my_modal.hide("set-quota");
    },
  },

  mounted() {
    // console.log(this.current);
  },
};
</script>

<style>
</style>
