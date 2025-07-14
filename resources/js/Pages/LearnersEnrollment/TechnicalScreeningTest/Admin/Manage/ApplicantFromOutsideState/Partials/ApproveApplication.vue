<template>
  <div class="row">
    <div class="col-md-12" v-if="applicant.admission.status == 'active'">
      <div class="card">
        <form @submit.prevent="approveApplication">
          <VueElementLoading
            :active="loading"
            :text="loading_text"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="card-body">
            <div class="row">
              <div class="col-md-5">
                <h5>Past result</h5>
                <img
                  width="350px"
                  height="500px"
                  :src="applicant.prev_sch_report_card"
                  alt="Previous School result"
                />
              </div>
              <div class="col-md-7">
                <h5>Applicant Information</h5>
                <div class="row">
                  <div class="col-md-4 mb-3">
                    <img
                      width="150px"
                      height="200px"
                      :src="applicant.user.image"
                    />
                  </div>
                  <div class="col-md-8 mb-3">
                    <b>Fullname: </b
                    >{{
                      applicant.user.lname +
                      " " +
                      applicant.user.fname +
                      " " +
                      applicant.user.mname
                    }}<br />
                    <b>Sex: </b>{{ applicant.user.sex }}<br />
                    <b>DoB: </b>{{ applicant.user.dob }}<br />
                    <b>Name of School : </b>{{ applicant.prev_sch_name }}<br />
                    <b>Current Class : </b>{{ applicant.prev_sch_cur_class
                    }}<br />
                  </div>
                  <div class="col-md-12 mb-3" v-if="resemblance.length > 0">
                    <div class="alert alert-danger">
                      Warning! This learner share similar names with the
                      following learners below.
                    </div>
                    <VuePerfectScrollbar>
                      <table class="table table-sm table-bordered table-hover">
                        <tbody>
                          <tr v-for="(res, index) in resemblance" :key="index">
                            <td>{{ index + 1 }}</td>
                            <td>
                              <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                  <div class="widget-content-left mr-3">
                                    <img
                                      width="42"
                                      height="50"
                                      :src="res.image"
                                      alt=""
                                      class="rounded"
                                    />
                                  </div>
                                  <div class="widget-content-left">
                                    <div class="widget-heading">
                                      {{
                                        res.lname +
                                        " " +
                                        res.fname +
                                        " " +
                                        res.mname
                                      }}
                                      <br />
                                      <div class="badge badge-danger">
                                        {{ res.userid }}
                                      </div>
                                    </div>
                                    <div class="float-right">
                                      {{ res.name }}
                                    </div>
                                    <div class="widget-subheading">
                                      {{ res.sex }}<br />
                                      {{ res.dob }}
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </td>
                            <td>
                              {{
                                res.student &&
                                res.student.school &&
                                res.student.school.school_name
                              }}
                            </td>

                            <td>
                              <button
                                class="btn btn-sm btn-primary"
                                v-if="res.userid"
                                @click="mergeStudentRecord(res)"
                              >
                                merge
                              </button>
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </VuePerfectScrollbar>
                  </div>
                </div>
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
            <button type="submit" class="btn btn-primary btn-sm">
              Approve Application
            </button>
          </div>
        </form>
      </div>
    </div>
    <div class="col-md-12" v-else>
      <div class="alert alert-danger">
        Sorry, This Screening Test Application NOT active for processing
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
    applicant: Object,
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      errorMsg: "",
      resemblance: [],
    };
  },
  methods: {
    approveApplication() {
      this.loading = true;
      this.loading_text = "Approving Applicant form. Please wait..";

      axios
        .put(
          route(
            "learners_enrollment.technical_screening_test.admin.manage.applicants_outside_state.approve_form",
            { applicant_id: this.applicant.id }
          )
        )
        .then((res) => {
          if (res.data.status) {
            this.$swal("Success", res.data.message, "success");
            this.closeMe();
            this.$emit("applicant-form-approved");
          } else {
            this.$swal("Error", res.data.message, "error");
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getNameResemblance() {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.manage.applicants_outside_state.get_name_resemblance",
            { applicant_id: this.applicant.id }
          )
        )
        .then((res) => {
          this.resemblance = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    mergeStudentRecord(res) {
      this.loading = true;
      this.loading_text = "fetching Name resemblance.  please wait..";
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.manage.applicants_outside_state.merge_student",
            { applicant_id: this.applicant.id }
          ),
          { user_id: res.student.user_id }
        )
        .then((res) => {
          this.getNameResemblance();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    closeMe() {
      this.my_modal.hide("approve-application");
    },
  },
  mounted() {
    console.log(this.admission);
    this.getNameResemblance();
  },
};
</script>

<style>
</style>
