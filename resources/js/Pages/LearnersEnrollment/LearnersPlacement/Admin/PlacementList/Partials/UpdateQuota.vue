<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      :text="loading_text"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="UpdateQuota">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="alert alert-info">
              This action will update all non-model school placement Quota with
              the total number of registered Learner
            </div>
          </div>
          <div class="col-md-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Admissions </span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.admission_id"
              >
                <option value="">--select Admission--</option>
                <option v-for="adm in admissions" :value="adm.id" :key="adm.id">
                  {{
                    adm.session &&
                    adm.session.session_name +
                      " " +
                      adm.apptype.apptype_name +
                      " " +
                      adm.admission_name
                  }}
                </option>
              </select>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button type="submit" class="btn btn-primary btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";

export default {
  components: {
    VueElementLoading,
    Pagination,
  },
  props: {
    my_modal: Object,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      admissions: {},
      filters: {},
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("update-quota");
    },
    getAllNormalPlacememtAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.learner_placement.admin.setup.get_all_paginated_admission",
            { fetch_type: "non-paginated" }
          )
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    UpdateQuota() {
      this.loading = true;
      this.loading_text = "Updating Placement quota. please wait...";
      axios
        .put(
          route(
            "learners_enrollment.learner_placement.admin.placement_list.update_placement_quota",
            { admission_id: this.filters.admission_id }
          )
        )
        .then((res) => {
          toastr.success("Operaton Successful");
          this.closeMe();
          eventBus.$emit("quota_updated");
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
  },

  mounted() {
    console.log(this.selected_data);
    this.getAllNormalPlacememtAdmission();
  },
};
</script>

<style>
</style>
