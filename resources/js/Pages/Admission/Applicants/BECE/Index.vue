<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-12" v-if="applicantsCount">
          <div class="alert alert-info">
            Note! Should you not have Microsoft Excel version higher than 2013
            install on your PC, you can also use the Open source WPS for result
            sheet download and Editing click the button below to download the
            latest WPS
            <a href="https://www.wps.com"
              ><button class="btn btn-primary ml-2">Download</button></a
            >
          </div>
        </div>
        <div class="col-sm-2">
          <button @click="$bvModal.show('create-card')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Application</div>
            </div>
          </button>
          <div class="card bg-success widget-chart">
            <div class="text-center font-weight-bold text-white">
              Total Uploaded Student
              <h2>{{ applicantsCount }}</h2>
            </div>
          </div>
        </div>
        <div class="col-sm-10">
          <div class="mb-3 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Applicants
              </div>

              <div class="btn-actions-pane-right" v-if="applicantsCount">
                <button class="btn btn-success mr-2" @click="downloadExcel">
                  <i class="pe-7s-cloud-download"></i>
                  <span
                    v-if="Dloading"
                    class="fa fa-spinner fa-spin fa-2x"
                  ></span>
                  <span v-else> Download Result Template </span>
                </button>
                <button
                  class="btn btn-warning mr-2"
                  @click="$bvModal.show('upload-result')"
                >
                  <i class="pe-7s-cloud-upload"></i>
                  Upload Result Template
                </button>
              </div>
            </div>
            <div class="card-body">
              <div class="row" v-if="applicants != ''">
                <VueElementLoading
                  :active="BeceStudentloading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-12" v-if="countIsPaid.length">
                  <div class="row">
                    <div class="col-6">
                      <div class="alert alert-danger">
                        You Still Have a Pending Payment for
                        {{ countIsPaid.length }} Student(s), Kindly make payment
                        before generating BECE code
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="alert alert-info">
                        <div class="row">
                          <div class="col-6">
                            <h2>
                              <strong
                                >₦{{
                                  (
                                    admissions.amount * calculateSelected.length
                                  ).toLocaleString()
                                }}</strong
                              >
                            </h2>
                          </div>
                          <div class="col-6">
                            <button
                              class="btn btn-primary ml-3"
                              @click="makePayment()"
                            >
                              Make Payment
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-12" v-if="countIsPaidYes.length">
                  <div class="alert alert-info">
                    Click on this Button to Generate BECE Code for imported
                    students
                    <button
                      class="btn btn-primary mr-3"
                      @click="generateBeceCode()"
                    >
                      Generate Bece Code
                    </button>
                  </div>
                </div>
                <div
                  class="col-12 text-right my-3"
                  v-if="$page.props.auth.school.school_category == 'private'"
                >
                  <inertia-link
                    :href="'/admission/client/bece/school-payment-history'"
                  >
                    <button class="btn btn-warning">
                      View Payment History
                    </button>
                  </inertia-link>
                </div>
                <div class="col-md-12">
                  <VueElementLoading
                    :active="BeceStudentloading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-bordered">
                    <tr>
                      <th>#</th>
                      <th>
                        <input
                          type="checkbox"
                          v-model="selectAll"
                          ref="rolesSelected"
                          @change="calcSelected"
                        />
                      </th>
                      <th>Basic Info</th>
                      <th>BECE NO.</th>

                      <th>App Status</th>
                      <th>Result Upload Status</th>
                      <th>Action</th>
                    </tr>
                    <tr v-for="(app, index) in applicants" :key="app.id">
                      <th>{{ index + 1 }}</th>
                      <th>
                        <input
                          type="checkbox"
                          v-model="selected"
                          :value="app.id"
                          number
                          v-if="app.is_paid == 'no'"
                          :name="'check' + index"
                          @change="calcSelected"
                        />
                        <span class="badge badge-success" v-else>Paid</span>
                      </th>
                      <th>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="app.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  app.lname + " " + app.fname + " " + app.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ app.gender }}, {{ app.dob }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ app.learner_id }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </th>
                      <th>{{ app.applicant_number }}</th>

                      <th>
                        <div
                          class="menu-header-btn-pane pt-1"
                          v-if="app.form_submit_status == 'pending'"
                        >
                          <div class="badge badge-danger">
                            Application Not Completed
                          </div>
                        </div>
                        <div class="menu-header-btn-pane pt-1" v-else>
                          <div class="badge badge-success">
                            Application Completed
                          </div>
                        </div>
                      </th>
                      <th>{{ app.is_uploaded == 1 ? "✔️" : "❌" }}</th>
                      <th>
                        <div class="btn-actions-pane-right actions-icon-btn">
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <!-- <div>
                                <inertia-link  :href="'/admission/client/bece/payment-history/' + app.id"  tabindex="0"  class="dropdown-item"> 
                                  <i class="dropdown-icon lnr-inbox"></i> View Payment History 
                                </inertia-link>
                              </div> -->
                            <div>
                              <button
                                v-if="
                                  app.learner_id == '' || app.learner_id == null
                                "
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                target="blank"
                                @click="setLearnerId(app)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Reconcile Learner's Id</span>
                              </button>
                              <button
                                v-if="
                                  $page.props.auth.school.school_category ==
                                  'private'
                                "
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('upload-image');
                                  getCurrentData(app);
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Upload Passport</span>
                              </button>
                            </div>
                            <div>
                              <button
                                v-if="
                                  $page.props.auth.school.school_category ==
                                  'private'
                                "
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('edit');
                                  getCurrentData(app);
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Edit Applicants</span>
                              </button>
                            </div>

                            <div
                              v-if="
                                $page.props.auth.school.school_category ==
                                  'private' && app.is_paid == 'no'
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="remove(app.id)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Remove Student</span>
                              </button>
                            </div>

                            <div
                              v-if="
                                $page.props.auth.school.school_category ==
                                'public'
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="remove(app.id)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Remove Student</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </th>
                    </tr>
                  </table>
                </div>
              </div>
              <div class="row" v-else>
                <VueElementLoading
                  :active="BeceStudentloading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-12 alert alert-info text-center">
                  <h5>You have no Application created yet</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-card"
      size="lg"
      hide-footer
      title="Create Application BECE."
    >
      <createAcct
        :my_modal="this.$bvModal"
        :admission="admissions"
        @student-imported="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="upload-image"
      size="lg"
      hide-footer
      title="Upload Application BECE Passport."
    >
      <uploadPassport
        :my_modal="this.$bvModal"
        :user="{ id: current.id, img: current.img }"
        @update-image="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <b-modal id="edit" size="lg" hide-footer title="Edit  BECE Application.">
      <editBece
        :my_modal="this.$bvModal"
        :user="current"
        @update="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- create Application modal -->
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool
        :my_modal="this.$bvModal"
        :applicant_id="current_applicant_id"
        :id="current_id"
        @schoolChanged="schoolChanged"
      />
    </b-modal>
    <!-- END create Application modal -->

    <!-- upload result modal -->
    <b-modal
      id="upload-result"
      size="md"
      hide-footer
      title="Upload Bulk Result for BECE Applicants"
    >
      <UploadResult
        :my_modal="this.$bvModal"
        :admId="admissions.id"
        @student-imported="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END upload result modal -->
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangeSchool from "./partials/ChangeSchool";
import UploadResult from "./partials/UploadResult";
import uploadPassport from "./partials/ChangeImage.vue";
import editBece from "./partials/Edit.vue";
import VueElementLoading from "vue-element-loading";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);
export default {
  components: {
    PageTitle,
    createAcct,
    ChangeSchool,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    UploadResult,
    uploadPassport,
    editBece,
  },
  data: () => ({
    heading: "BECE Applications",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    Dloading: false,
    BeceStudentloading: true,
    admission_id: "",
    current_applicant_id: "",
    current_id: "",
    current: {},
    applicants: [],
    countIsPaid: [],
    countIsPaidYes: [],
    applicantsCount: 0,
    calculateSelected: [],
    admissions: {},
    admission: {},
    filter: {},
    count: 0,
    selected: [],
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getActiveBeceAdmission();
  },
  methods: {
    fetchParentApplicants(id = null) {
      // return alert(id);
      this.BeceStudentloading = true;
      axios
        .get(
          route("admission.client.bece.get_applicant", {
            admission_id: id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.applicants = res.data;

          this.requery_if_private(res.data);

          this.applicantsCount = this.applicants.length;

          this.countIsPaid = this.applicants.filter((ele) => {
            return ele.is_paid == "no";
          });

          this.countIsPaidYes = this.applicants.filter((ele) => {
            return ele.is_paid == "yes" && !ele.applicant_number;
          });

          this.BeceStudentloading = false;
        })
        .catch((err) => {
          this.BeceStudentloading = false;
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },
    calcSelected() {
      this.calculateSelected = this.selected;
    },
    getSelected() {},
    downloadExcel() {
      this.Dloading = true;
      axios({
        url: route("admission.client.bece.downloadTemplate"),
        method: "post",
        data: {
          applicantData: this.applicants,
          school_id: this.$page.props.auth.school.id,
          admId: this.admissions.id,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session.session_name +
              "_" +
              this.$page.props.auth.school.school_name +
              "_BECE_result_template.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
          this.Dloading = false;
        })
        .finally(() => {
          this.Dloading = false;
        });
    },

    getActiveBeceAdmission() {
      this.BeceStudentloading = true;
      axios
        .get(route("admission.getOpenedAdmissions", { id: 2 }))
        .then((res) => {
          this.admissions = res.data;
          this.fetchParentApplicants(this.admissions.id);
          this.BeceStudentloading = false;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },

    generateBeceCode() {
      this.loading = true;
      axios
        .get(
          route("admission.client.bece.generate_bece_code", {
            admission_id: this.admissions.id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          toastr["success"]("Bece Number Generated Successfully", "Success");
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    makePayment(data) {
      if (this.selected.length) {
        axios
          .post(route("admission.client.bece.payment"), {
            selectedApplicant: this.selected,
            admission: this.admissions,
          })
          .then((res) => {
            this.makeSkoolPayPayment(res.data);
            // this.applicants = res.data;
          })
          .catch((err) => {
            // this.$swal("Error", "Network Issue.Pls try again ", "error");
          })
          .finally(() => {
            this.loading = false;
          });
      } else {
        toastr["error"](
          "Please Select at least one student for payment",
          "Error"
        );
      }
    },

    fetchPayHistory(applicant_id) {
      this.loading = true;
      axios
        .post(
          route("admission.client.bece.fetch_bece_payment_history", {
            user_id: applicant_id,
          })
        )
        .then((res) => {
          this.history = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    async requery_if_private(data) {
      // this is to find a student that has not paid from the students on this page..
      // if found, and the school is private school, fetch the payment history of that student and start running
      // check status on each of the students payment history provided the transaction is pending...

      var findStudent = data.find((stu) => {
        return stu.is_paid == "no";
      });

      if (
        this.$page.props.auth.school.school_category == "private" &&
        findStudent
      ) {
        try {
          var studentHistories = await axios.post(
            route("admission.client.bece.fetch_bece_payment_history", {
              user_id: findStudent.id,
            })
          );

          studentHistories.data.forEach((ele) => {
            if (ele.status == "pending") {
              this.checkStatus(findStudent.id, ele.batch_id);
            }
          });
          // if(this.count){
          //   this.fetchParentApplicants(this.admissions.id);
          // }
          // this.count++;
        } catch (error) {}
      }
    },

    checkStatus(applicant_id, batch_id) {
      this.loading = true;
      axios
        .post(
          route("admission.client.bece.pay_callback", {
            user_id: applicant_id,
          }),
          { request_id: batch_id }
        )
        .then((res) => {
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrentData(data) {
      this.current = data;
    },

    schoolChanged() {
      this.$inertia.visit("/ce");
    },

    remove(bece_id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Student From BECE",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          let uri = this.route("admission.client.bece.remove", {
            bece_id: bece_id,
          });
          axios
            .post(uri, { admission: this.admissions })
            .then((res) => {
              toastr["success"]("Students Removed successfully", "Success");
              this.fetchParentApplicants(this.admissions.id);
              this.closeMe();
            })
            .catch((err) => {
              this.$swal("Cancelled", err.response.data.message, "info");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    setLearnerId(learner_deatails) {
      this.loading = true;
      axios
        .post(
          route("script_distribution.admin.script.reconcile_learner", {
            details: learner_deatails,
          })
        )
        .then((res) => {
          this.fetchParentApplicants(this.admissions.id);
          if (res.status == 200) {
            toastr.success(res.data.message);
          } else if (res.status == 205) {
            toastr.error(res.data.message);
          } else if (res.status == 206) {
            toastr.error(res.data.message);
          } else if (res.status == 405) {
            toastr.error(res.data.message);
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  computed: {
    selectAll: {
      get: function () {
        return this.applicants
          ? this.selected.length == this.applicants.length
          : false;
      },
      set: function (value) {
        var selected = [];

        if (value) {
          this.applicants.forEach(function (applicant) {
            if (applicant.is_paid == "no") selected.push(applicant.id);
          });
        }

        this.selected = selected;
      },
    },
  },
};
</script>

<style>
</style>
