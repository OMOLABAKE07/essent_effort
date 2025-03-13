<template>
  <div>
    <div class="card">
      <div class="card-header">Outgoing Placement</div>
      <div class="card-body">
        <div class="row">
          <div class="col-12">
            <div class="alert alert-info">
              <p class="text-danger">
                <strong
                  >Please, ensure that only the platform fee is paid to Globus
                  account</strong
                >
              </p>
              <div v-if="school_admission?.status == 'active'">
                <div
                  class="row my-3"
                  v-for="(adm, i) in school_admission?.admission_payments"
                  :key="i"
                >
                  <div class="col-8">
                    <h6>
                      <strong
                        >₦{{
                          (
                            adm?.payment_schedule?.amount *
                            calculateSelected.length
                          ).toLocaleString()
                        }}</strong
                      >
                      ({{ adm.payment_schedule.payment_name.name }})
                    </h6>
                  </div>

                  <div class="col-4">
                    <button
                      class="btn btn-primary btn-sm"
                      @click="
                        fetchApprovedStudentPaymentForBece(
                          adm?.payment_schedule?.id
                        )
                      "
                      v-if="i == 0 && approved_std_payment[0] < applicantsCount"
                    >
                      Make Payment
                    </button>
                    <span
                      class="btn btn-secondary btn-sm"
                      :disabled="true"
                      v-if="
                        i == 0 && approved_std_payment[0] >= applicantsCount
                      "
                      >paid</span
                    >

                    <button
                      class="btn btn-primary btn-sm"
                      @click="
                        fetchApprovedStudentPaymentForBece(
                          adm.payment_schedule.id,
                          true
                        )
                      "
                      v-if="
                        i == school_admission.admission_payments.length - 1 &&
                        approved_std_payment[1] < applicantsCount
                      "
                      :disabled="
                        i == school_admission.admission_payments.length - 1 &&
                        approved_std_payment[0] < applicantsCount
                      "
                    >
                      Make Payment
                    </button>
                    <span
                      class="btn btn-secondary btn-sm"
                      :disabled="true"
                      v-if="
                        i == school_admission.admission_payments.length - 1 &&
                        approved_std_payment[1] >= applicantsCount
                      "
                      >paid</span
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Admissions filter</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.admission_id"
                @change="getRecords(filters)"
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
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Placement Status</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filters.placed_status"
                @change="getRecords(filters)"
              >
                <option value="">--select Admission--</option>
                <option value="placed">Placed</option>
                <option value="unplaced">Unplaced</option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">LIN</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="filters.search"
              />
              <div class="input-group-append">
                <button
                  type="button"
                  @click="getEligibleLearnerForPlacement(filters)"
                  class="btn btn-primary btn-sm"
                >
                  Search
                </button>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <VueElementLoading
            :active="loading"
            :text="loading_text"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col-md-12">
            <div
              class="alert alert-success"
              v-if="school_admission.status == 'active'"
            >
              The selected placement batch is open for Learners placement. Use
              the action button at the front of each learner to place the
              learner to school.
            </div>
            <div
              class="alert alert-danger"
              v-if="school_admission.status == 'inactive'"
            >
              Sorry! The selected placement batch is Currently Close for
              Learners Placement
            </div>
          </div>
          <div class="col-md-12">
            <div class="alert alert-info text-center" v-if="msg">
              <h5>
                {{ "Payment Schdule No Yet Set For This FLSRC Admission" }}
              </h5>
            </div>
            <div>
              <div
                class="table-responsive-sm"
                v-if="
                  placable_learners.data && placable_learners.data.length > 0
                "
              >
                <table
                  class="table table-sm table-bordered table-hover"
                  v-if="school_admission.admission_sch_eligible"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="5%">
                        <input
                          type="checkbox"
                          v-model="selectAll"
                          ref="rolesSelected"
                          @change="calcSelected"
                        />
                      </th>
                      <th width="30%">Learner's Info.</th>
                      <th width="40%" colspan="2" class="text-center">
                        Register Subject
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(plc, index) in placable_learners.data"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <th>
                        <div
                          v-if="
                            $page.props.auth.school.school_category ==
                              'aprivate' ||
                            $page.props.auth.school.school_category ==
                              'uprivate'
                          "
                        >
                          <input
                            type="checkbox"
                            v-model="selected"
                            :value="plc.user_id"
                            number
                            v-if="plc.is_paid == 0"
                            :name="'check' + index"
                            @change="calcSelected"
                          />
                          <span class="badge badge-success" v-else>Paid</span>
                        </div>
                        <!-- <span class="badge badge-success" v-else>Paid</span> -->
                      </th>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="plc.user.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  plc.user.lname +
                                  " " +
                                  plc.user.fname +
                                  " " +
                                  plc.user.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ plc.user.sex }}<br />
                                {{ plc.user.dob }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ plc.user.userid }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td
                        class="text-center font-weight-bold"
                        v-for="subject in subject_teachers"
                        :key="subject.id"
                      >
                        <div>
                          {{ subject.subject_name }}
                          <div :id="'spin' + subject.id + index" class="mySpin">
                            <span class="fa fa-spinner fa-spin fa-2x"></span>
                          </div>
                          <div :id="'mark' + subject.id + index">
                            <i
                              style="cursor: pointer"
                              class="pe-7s-check pe-2x font-weight-bold text-success"
                              v-if="plc?.religion_subject"
                              @click="
                                addOrRemoveCourse(
                                  plc.user.id,
                                  subject.id,
                                  index
                                )
                              "
                            ></i>
                            <i
                              style="cursor: pointer"
                              class="pe-7s-close-circle pe-2x font-weight-bold text-danger"
                              v-else
                              @click="
                                addOrRemoveCourse(
                                  plc.user.id,
                                  subject.id,
                                  index
                                )
                              "
                            ></i>
                          </div>
                        </div>
                      </td>
                      <!-- <td v-else>
                        v-if="plc.is_paid == 1"

                        <div class="alert alert-success">
                          <b
                            >Complete FSLC Payment fees,then register subject
                          </b>
                        </div>
                      </td> -->
                    </tr>
                  </tbody>
                </table>

                <div class="alert alert-danger" v-else>
                  <h5 class="text-center">
                    Your School is not Eligible for Placement Registration,
                    Please Contact the Ministry for more information.
                  </h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer" v-if="school_admission.admission_sch_eligible">
        <pagination
          :links="placable_learners.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>
  </div>
</template>
<script>
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import vueEasyPrint from "vue-easy-print";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  props: {},
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Pagination,
    vueEasyPrint,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      filters: {},
      admissions: {},
      placable_learners: {},
      school_admission: {},
      slected_data: {},
      analytics: {},
      analyticsLoading: false,
      placable_learners_print: [],
      selected: [],
      existing_paid_student_data: [],
      approved_std_payment: 0,
      calculateSelected: [],
      countIsPaid: [],
      countIsPaidYes: [],
      admissions: {},
      jss3StudCount: 0,
      subject_teachers: {},
      subAllocationLoading: false,
      msg: false,
      applicantsCount: 0,
    };
  },

  methods: {
    setSelectedItem(d) {
      this.slected_data = d;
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

          var activeAdm = this.admissions.filter((ele) => {
            return ele.status == "active";
          });

          this.filters.admission_id = activeAdm[0] && activeAdm[0].id;

          this.getRecords();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getEligibleLearnerForPlacement(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "Fetching Eligible Learner for placement";
      ("Fetching all eligble Learners for your school please wait...");
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.learner_placement.admin.process.get_eligible_learners_flsc"
          );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.placable_learners = res.data.data;
          this.school_admission = res.data.admission;
          this.applicantsCount = res.data?.data?.data?.length;

          this.msg = false;
        })
        .catch((err) => {
          this.loading = false;
          //   console.log(err?.response.data.message);
          this.msg = true;
          //   this.msg = err?.response.data.message;
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    fetchApprovedStudentPaymentForBece(id, status = false) {
      this.loading = true;
      axios
        .post(
          route("learners_enrollment.bece.client.payment_student_approve", {
            payment_schedule_id: id,
          }),
          { selectedApplicant: this.selected, admission: this.admissions }
        )
        .then((res) => {
          this.existing_paid_student_data =
            res.data && res.data.check_existing_paid_for_student;

          if (this.existing_paid_student_data.length > 0) {
            this.$bvModal.show("view-approved-student");
          } else {
            if (status == true) {
              this.makePayment(id, true);
            } else {
              this.makePayment(id);
            }
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getNextPage(k) {
      this.getEligibleLearnerForPlacement(this.filters, k);
    },
    getRecords() {
      this.getEligibleLearnerForPlacement(this.filters);
    },
    makePayment(id, status = false) {
      if (this.selected.length) {
        if (status && this.approved_std_payment[0] < this.applicantsCount) {
          this.$swal(
            "Cancelled",
            "Please Ensure you have completed the payment of platform fee for all your students",
            "info"
          );
          this.loading = false;
          return;
        }
        this.$swal({
          icon: "warning",
          title:
            status == false
              ? "Please, ensure that only the platform fee is paid to Globus account"
              : "Pay for Bece Application fee",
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
            // this.$inertia
            axios
              .post(
                route("learners_enrollment.bece.client.payment", {
                  payment_schedule_id: id,
                }),
                {
                  selectedApplicant: this.selected,
                  admission: this.admissions,
                  status: status,
                }
              )
              .then((res) => {
                if (res?.data?.status == false) {
                  this.makeSkoolPayPayment(res.data);
                } else {
                  this.$inertia
                    .post("/learners_enrollment/bece/client/payment/" + id, {
                      selectedApplicant: this.selected,
                      admission: this.admissions,
                      status: status,
                    })
                    .then((res) => {
                      //  this.payWithAutocredit(res.data)
                    })
                    .catch((err) => {
                      // this.$swal("Error", err.response.data.message, "error");
                    })
                    .finally(() => {
                      this.loading = false;
                    });
                }
                // this.applicants = res.data;
              })
              .catch((err) => {
                // this.$swal("Error", "Network Issue.Pls try again ", "error");
              })
              .finally(() => {
                this.loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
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
        (this.$page.props.auth.school.school_category == "uprivate" ||
          this.$page.props.auth.school.school_category == "aprivate") &&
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
    approvedPayment(admission) {
      this.loading = true;
      axios
        .get(
          route("learners_enrollment.bece.client.get_approved_payment", {
            admission_id: admission ? admission : this.admissions.id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.approved_std_payment = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getSubjects() {
      this.subAllocationLoading = true;
      axios({
        method: "get",
        url: this.route(
          "core.structure.registration.subject_teacher.get_subjects_religion",
          {
            school_id: this.$page.props.auth.school.id,
          }
        ),
      })
        .then((res) => {
          this.subject_teachers = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "error", "error");
        })
        .finally(() => {
          this.subAllocationLoading = false;
        });
    },
    // verify(user_subject, subject_id) {
    //   var filterdData = user_subject.filter((ele) => {
    //     return ele.subject_id == subject_id;
    //   });
    //   return filterdData.length;
    // },

    //add or remove registration
    addOrRemoveCourse(user_id, subj_id, index) {
      // return console.log(user_id, subj_id, index, 7374646);

      document.getElementById("spin" + subj_id + index).style.display = "block";
      document.getElementById("mark" + subj_id + index).style.display = "none";
      this.loading = true;
      axios({
        method: "post",
        url: this.route(
          "learners_enrollment.learner_placement.admin.process.register_flsc_subject"
        ),
        data: {
          user_id: user_id,
          subj_id: subj_id,
        },
      })
        .then((res) => {
          this.getRegisteredStudents(this.classSchId, this.ses_term_id);
          document.getElementById("mark" + subj_id + index).style.display =
            "block";
          document.getElementById("spin" + subj_id + index).style.display =
            "none";
          toastr.success("Registration Successful", "Success");
        })
        .catch((err) => {
          document.getElementById("mark" + subj_id + index).style.display =
            "block";
          document.getElementById("spin" + subj_id + index).style.display =
            "none";
          toastr.error("Error", "Error");
        })
        .finally(() => {
          document.getElementById("mark" + subj_id + index).style.display =
            "block";
          document.getElementById("spin" + subj_id + index).style.display =
            "none";
          this.loading = false;
        });
    },
    registerAllSubject(filters = null, url = false) {
      this.$swal({
        icon: "warning",
        title: "Register all Subjects",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.register_all_subjects_for_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              //   this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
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
    regPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Register " + subject.subject_name + " for all student",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.register_subject_for_all_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
                subject_id: subject.id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              //   this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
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
    deRegPerticularSubject(subject) {
      this.$swal({
        icon: "warning",
        title: "Remove " + subject.subject_name + " for all student",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios({
            method: "post",
            url: this.route(
              "core.structure.registration.de_register_subject_for_all_student"
            ),
            data: {
              filters: {
                class_school_id: this.classSchId,
                session_term_id: this.ses_term_id,
                programme_id: this.prog_id,
                subject_id: subject.id,
              },
            },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              //   this.getRegisteredStudents(this.classSchId, this.ses_term_id);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Registering Subjects for Students", "error");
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
    calcSelected() {
      this.calculateSelected = this.selected;
    },
  },
  mounted() {
    this.getAllNormalPlacememtAdmission();
    this.getSubjects();
  },
  computed: {
    selectAll: {
      get: function () {
        return this.placable_learners?.data
          ? this.selected.length == this.placable_learners?.data.length
          : false;
      },
      set: function (value) {
        var selected = [];

        if (value) {
          this.placable_learners?.data.forEach(function (applicant) {
            if (applicant?.is_paid == 0) selected.push(applicant.user.id);
          });
        }

        this.selected = selected;
      },
    },
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
</style>
