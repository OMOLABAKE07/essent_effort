<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-md-6">
          <div class="alert alert-info">
            <b>Note!</b> Identification Number (LIN) is REQUIRED for all
            Applicants from Public and Private Schools in Ogun State to COMPLETE
            the online Ogun State Technical & Vocational Education Board
            (OGSTVEB). Applicants should contact their School Heads for the LIN.
          </div>
        </div>
        <div class="col-md-6">
          <div class="alert alert-danger">
            For which account has been debited, click on the
            <font-awesome-icon icon="th" /> and select my Payment from the
            Action Menu to auto update your transaction. The status will be
            automatically updated as APPROVED if the transaction is found
            successful. Otherwise, check with your Bank
          </div>
        </div>
        <div class="col-md-6">
          <div class="alert alert-success">
            Click the
            <font-awesome-icon icon="th" /> button below to create new
            application
          </div>
        </div>

        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i
                  class="header-icon fa fa-user-plus mr-3 text-muted opacity-6"
                >
                </i>
                Screening Test Application Page.
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-application')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Create Application</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter By Admissions</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.admission_id"
                      @change="getMyApplication(filters)"
                    >
                      <option value="">--select session--</option>
                      <option
                        v-for="adm in admissions"
                        :value="adm.id"
                        :key="adm.id"
                      >
                        {{
                          adm.session.session_name + " " + adm.admission_name
                        }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Filter</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                    <div class="input-group-append">
                      <button
                        type="button"
                        @click="getMyApplication(filters)"
                        class="btn btn-primary btn-sm"
                      >
                        Search
                      </button>
                    </div>
                  </div>
                </div>
              </div>
              <hr />
              <div class="row">
                <VueElementLoading
                  :active="loading"
                  :text="loading_text"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-md-12" v-if="myApplicants.data">
                  <div class="row">
                    <div
                      class="col-md-4 mb-3"
                      v-for="(app, index) in myApplicants.data"
                      :key="index"
                    >
                      <div class="card">
                        <div class="card-header">
                          Form Number: {{ app.form_number }}
                        </div>
                        <div class="card-body">
                          <div class="row">
                            <div class="col-4 mb-2">
                              <img
                                :src="app.user.image"
                                width="100px"
                                height="120px"
                              />
                            </div>
                            <div class="col-sm-8 mb-2">
                              <p>
                                <b>LIN:</b> {{ app.user.userid }}<br />
                                <b>Full Name:</b>
                                {{
                                  app.user.lname +
                                  " " +
                                  app.user.fname +
                                  " " +
                                  app.user.mname
                                }}<br />
                                <b>Gender/DoB:</b>
                                {{ app.user.sex + "/" + app.user.dob }} <br />
                                <b>Form Submit Status:</b>
                                {{ app.form_submit_status }}<br />
                                <b>Screening Score:</b>
                                {{ app.ce_score }}<br />
                              </p>
                            </div>
                            <div class="col-sm-12 mb-2">
                              <div class="alert alert-info">
                                <b>School Choice 1:</b>
                                {{
                                  app.school_choice_one &&
                                  app.school_choice_one.school_name
                                }}
                              </div>

                              <div
                                class="alert alert-success"
                                v-if="
                                  app.admission.is_result_uploaded == 'yes' &&
                                  app.admitted_school_id > 1
                                "
                              >
                                <b>Admitted School:</b>
                                {{
                                  app.admitted_school &&
                                  app.admitted_school.school_name
                                }}
                              </div>

                              <div
                                class="alert alert-warning"
                                v-if="
                                  app.ce_score > 0 &&
                                  app.admission.is_result_uploaded == 'yes' &&
                                  app.cutoff > app.ce_score &&
                                  app.admitted_school_id < 1
                                "
                              >
                                Sorry. You do not meet the cut-of mark on this
                                school. Click the change school button below

                                <br />
                                <button
                                  v-if="
                                    app.ce_score > 0 &&
                                    app.admission.is_result_uploaded == 'yes' &&
                                    app.cutoff > app.ce_score
                                  "
                                  type="button"
                                  class="btn btn-sm btn-danger"
                                  @click="
                                    setSelectedData(app);
                                    $bvModal.show('change-school');
                                  "
                                >
                                  Change School
                                </button>
                                <div v-else class="alert alert-danger">
                                  Sorry admission is closed you can not perform
                                  this action anymore
                                </div>
                              </div>

                              <div
                                class="alert alert-warning"
                                v-if="
                                  app.form_submit_status == 'submitted' &&
                                  app.form_approve_status == 'pending'
                                "
                              >
                                <b>Note:</b>
                                Outside the State Applicant will not be able to
                                print their Application Form after submission,
                                untill LIN Verification is conducted on such
                                application
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="d-block text-right card-footer">
                          <button
                            type="button"
                            class="btn btn-sm btn-alternate"
                            @click="
                              setSelectedData(app);
                              $bvModal.show('transaction-history');
                            "
                          >
                            Pay. History
                          </button>

                          <a
                            :href="
                              route(
                                'learners_enrollment.technical_screening_test.client.form.print',
                                { applicant_id: app.id }
                              )
                            "
                            v-if="
                              app.form_submit_status == 'submitted' &&
                              app.form_approve_status == 'approved'
                            "
                            class="btn btn-info btn-sm"
                            target="tabs"
                          >
                            Print Form
                          </a>
                          <!-- Temporary comment -->

                          <a
                            v-if="app.form_submit_status == 'pending'"
                            target="tabs"
                            :href="
                              route(
                                'learners_enrollment.technical_screening_test.client.form.index',
                                { applicant_id: app.id }
                              )
                            "
                            class="btn btn-primary btn-sm"
                            >Complete Form</a
                          >
                          <button
                            v-if="
                              app.form_submit_status == 'submitted' &&
                              app.admission.apply_status == 'active'
                            "
                            type="button"
                            class="btn btn-sm btn-warning"
                            @click="enableFormEdit(app)"
                          >
                            Edit Form
                          </button>
                          <a
                            v-if="app.admitted_school_id > 0"
                            target="tabs"
                            :href="
                              route(
                                'learners_enrollment.technical_screening_test.client.form.print_admission_letter',
                                { applicant_id: app.id }
                              )
                            "
                            class="btn btn-primary btn-sm"
                            >Print Adm. Letter</a
                          >
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="myApplicants.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>

    <!-- create Application modal -->
    <b-modal
      id="create-application"
      size="lg"
      hide-footer
      title="Create Application for Ogun State Technical & Vocational Education Board (OGSTVEB)."
    >
      <CreateApplication
        :my_modal="this.$bvModal"
        @applicantcreated="getMyApplication()"
      />
    </b-modal>

    <b-modal
      id="transaction-history"
      size="xl"
      hide-footer
      title="Transaction History"
    >
      <PayHistory :my_modal="this.$bvModal" :applicant="selectedData" />
    </b-modal>

    <b-modal id="change-school" hide-footer title="Change School">
      <ChangeAdmittedSchool
        :my_modal="this.$bvModal"
        :applicant="selectedData"
      />
    </b-modal>
  </div>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import CreateApplication from "./Partials/CreateApplication";
import ChangeAdmittedSchool from "./Partials/ChangeSchool";
import PayHistory from "./Partials/PayHistory";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
    CreateApplication,
    ChangeAdmittedSchool,
    Link,
    PayHistory,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Ogun State Technical & Vocational Education Board (OGSTVEB)",
      subheading: "Application Page",
      loading: false,
      loading_text: "",
      icon: "fa fa-user-plus icon-gradient bg-tempting-azure",
      filters: {},
      current_admission: {},
      admissions: {},
      myApplicants: {},
      selectedData: {},
    };
  },
  methods: {
    enableFormEdit(app) {
      this.$swal({
        icon: "info",
        title: "Edit Application form",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: false,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .get(
              this.route(
                "learners_enrollment.technical_screening_test.client.form.reverse_submission",
                { applicant_id: app.id }
              )
            )
            .then((res) => {
              toastr.success("You can now edit your form.");
              this.$inertia.visit(
                this.route(
                  "learners_enrollment.technical_screening_test.client.form.index",
                  { applicant_id: app.id }
                )
              );
            })
            .catch((err) => {
              toastr.error("Unable to perform operation");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getAllCEAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.get_all_paginated_admission",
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

    getMyApplication(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching your applicantions record. Please wait... ";
      let uri = url
        ? url
        : route(
            "learners_enrollment.technical_screening_test.client.my_applicants"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.myApplicants = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getNextPage(k) {
      this.getMyApplication(this.filters, k);
    },
    setSelectedData(d) {
      this.selectedData = d;
    },
  },

  mounted() {
    this.getAllCEAdmission();
    this.getMyApplication();
  },
  created() {
    eventBus.$on("school-added-to-admission", () => {});
  },
};
</script>

<style></style>
