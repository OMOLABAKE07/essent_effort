<template>
  <div>
    <div class="row">
      <div class="col-md-12 mb-3">
        <div class="step-progress">
          <div class="steps">
            <div class="step" :class="{ active: currentStep >= 1 }">
              <span class="step-number">1</span>
              <span class="step-title">Instructions</span>
            </div>
            <div class="step" :class="{ active: currentStep >= 2 }">
              <span class="step-number">2</span>
              <span class="step-title">select trade sectors </span>
            </div>
            <div class="step" :class="{ active: currentStep >= 3 }">
              <span class="step-number">3</span>
              <span class="step-title">student registration </span>
            </div>
            <!-- <div class="step" :class="{ active: currentStep >= 4 }">
              <span class="step-number">4</span>
              <span class="step-title">payment </span>
            </div>
            <div class="step" :class="{ active: currentStep >= 5 }">
              <span class="step-number">5</span>
              <span class="step-title">Receipt </span>
            </div> -->
          </div>
        </div>
      </div>
      <div class="col-md-12 mb-3">
        <div v-if="currentStep === 1">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div
                  class="card-header"
                  style="
                    background: #f3f2e5 !important;
                    text-transform: none !important;
                  "
                >
                  <div class="d-flex align-items-center px-md-5 px-2">
                    <div class="me-2">
                      <i
                        class="fa fa-question step-number"
                        aria-hidden="true"
                      ></i>
                    </div>
                    <div class="d-flex flex-column gap-1 ps-2 ml-md-2 ml-1">
                      <h4 class="m-0"><b> Application Instructions </b></h4>
                      <small class="text-sm" style="color: #777777"
                        >Read the Instructions Carefully before Applying</small
                      >
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="p-md-4 p-md-2 p-1">
                        <h5>
                          <strong>
                            Please read the following instructions carefully
                            before proceeding with your certification
                            application
                          </strong>
                        </h5>
                        <ul class="mt-4 mb-3">
                          <li class="mb-2">
                            Ensure all student information is accurate and
                            matches their official documents
                          </li>
                          <li class="mb-2">
                            You can apply for multiple trade sectors in a single
                            application
                          </li>
                          <li class="mb-2">
                            Payment must be completed before the certification
                            request can be processed
                          </li>
                          <li>Keep your receipt for future reference</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <button
                    @click="nextStep"
                    class="btn btn-success"
                    style="background: #118e34 !important"
                  >
                    Apply NOW <i class="fa fa-arrow-right ml-2"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="currentStep === 2">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div
                  class="card-header"
                  style="
                    background-color: #fff5f5 !important;
                    text-transform: none !important;
                  "
                >
                  <div class="d-flex align-items-center px-md-5 px-md-2">
                    <!-- <div class="me-2">
                      <i
                        class="fa fa-question step-number"
                        aria-hidden="true"
                      ></i>
                    </div> -->
                    <div class="d-flex flex-column gap-1 ps-2 ml-2">
                      <h4 class="m-0"><b> Select Trade Sectors </b></h4>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <vue-element-loading
                    :active="loading"
                    spinner="bar-fade-scale"
                    color="var(--primary)"
                  />
                  <div class="px-md-5 px-3 py-4">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="row">
                          <div
                            v-if="skill_areas.length === 0 && !loading"
                            class="col-md-12 mb-2"
                          >
                            <div class="alert alert-info">
                              <h5>No qualifications available.</h5>
                            </div>
                          </div>
                          <div
                            v-for="(skill_area, index) in skill_areas"
                            :key="skill_area.id"
                            class="col-md-6 mb-2 py-3"
                            :class="{ 'py-3': index % 2 === 0 }"
                          >
                            <div class="form-check">
                              <div
                                class="custom-border d-flex align-items-center py-3 px-5"
                              >
                                <input
                                  type="checkbox"
                                  class="form-check-input custom-checkbox"
                                  :id="`check_${index}`"
                                  :name="`sector[${skill_area.sector_id}]`"
                                  :value="skill_area.sector_id"
                                  v-model="selectedSkillArea"
                                  @change="filterSelectedSkillAreas"
                                />
                                <label
                                  :for="`check_${index}`"
                                  class="form-check-label ml-4"
                                >
                                  <h5 class="m-0">
                                    <strong>{{
                                      skill_area.skill_area_sector?.sector_name
                                    }}</strong>
                                  </h5>
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div
                    class="mt-3 d-flex justify-content-between w-100 align-items-center"
                  >
                    <div>
                      <button
                        @click="previousStep"
                        class="btn btn-outline-success"
                      >
                        <i class="fa fa-arrow-left mr-2"></i>
                        Back
                      </button>
                    </div>
                    <div>
                      <button
                        @click="nextStep"
                        class="btn btn-success mr-auto float-right"
                        style="background: #118e34 !important"
                      >
                        Continue <i class="fa fa-arrow-right ml-2"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-if="currentStep === 3">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div
                  class="card-header"
                  style="text-transform: none !important"
                >
                  <div class="d-flex align-items-center px-md-5 px-md-2">
                    <!-- <div class="me-2">
                      <i
                        class="fa fa-question step-number"
                        aria-hidden="true"
                      ></i>
                    </div> -->
                    <div class="d-flex flex-column gap-1 ps-2 ml-2">
                      <h4 class="m-0"><b> Student Registration</b></h4>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="px-md-5 px-3">
                    <div class="row">
                      <div class="col-md-12 mb-2">
                        <div
                          class="btn-actions-pane-right text-capitalize actions-icon-btn float-right py-3"
                        >
                          <button
                            class="btn btn-success"
                            @click="$bvModal.show('create-skill_qua')"
                            style="background-color: #118e34 !important"
                          >
                            <i class="pe-7s-plus mr-2"></i>
                            Add Student
                          </button>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div
                          style="background-color: #f7f7f7; border-radius: 4px"
                          class="p-3 border"
                        >
                          <VueElementLoading
                            :active="loading"
                            spinner="line-scale"
                            color="var(--primary)"
                          />
                          <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                              <thead>
                                <tr>
                                  <th>Full Name</th>
                                  <td>Skill Qualification</td>
                                  <th>Gender</th>
                                  <th>Email</th>
                                  <th>D.O.B</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody>
                                <tr
                                  v-for="(student, index) in students"
                                  :key="index"
                                >
                                  <td>
                                    {{
                                      student.fname +
                                      " " +
                                      student.lname +
                                      " " +
                                      student.mname
                                    }}
                                  </td>
                                  <td>{{ student.sector_name }}</td>
                                  <td>{{ student.gender }}</td>
                                  <td>{{ student.email }}</td>
                                  <td>{{ student.dob }}</td>
                                  <td>
                                    <button
                                      class="btn btn-sm btn-danger"
                                      @click="deleteStudent(index)"
                                    >
                                      Delete <i class="fa fa-trash ml-2"></i>
                                    </button>
                                  </td>
                                </tr>
                              </tbody>
                            </table>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div
                    class="mt-3 d-flex justify-content-between w-100 align-items-center"
                  >
                    <div>
                      <button
                        @click="previousStep"
                        class="btn btn-outline-success"
                      >
                        <i class="fa fa-arrow-left mr-2"></i>
                        Back
                      </button>
                    </div>
                    <div>
                      <button
                        @click="createApplication()"
                        class="btn btn-success mr-auto float-right"
                        style="background: #118e34 !important"
                      >
                        Submit For Processing <i class="fa fa-arrow-right ml-2"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <b-modal
            id="create-skill_qua"
            title="Add New Student"
            hide-footer
            size="lg"
          >
            <add-student-modal
              :selectedSkillAreaFiltered="selectedSkillAreaFiltered"
              @student-added="handleStudentAdded"
            />
          </b-modal>
        </div>

        <!--  -->
        <!-- <div v-if="currentStep === 4">
          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div
                  class="card-header"
                  style="
                    display: block !important;
                    text-transform: none !important;
                    padding-top: 10px !important;
                  "
                >
                  <div
                    class="d-flex justify-content-between px-md-5 px-md-2"
                    style="
                      display: flex !important;
                      justify-content: space-between !important;
                    "
                  >
                    <div>
                      <h4 class="float-left"><b>Payment Details</b></h4>
                    </div>
                    <div>
                      <button
                        class="btn btn-alternate btn-sm float-right w-25"
                        @click="$bvModal.show('transaction-history')"
                        type="button"
                      >
                        View Paylist
                      </button>
                    </div>
                  </div>
                </div>

                <div class="card-body">
                  <div class="px-md-5 px-3">
                    <div class="row">
                      <div class="col-md-12">
                        <div
                          style="background-color: #f7f7f7; border-radius: 4px"
                          class="p-3 border"
                        >
                          <h3 class="text-dark text-sm summary">Summary</h3>
                          <div
                            class="mt-2"
                            v-if="paymentList?.summary?.length > 0"
                          >
                            <div
                              class="d-flex justify-content-between align-items-center"
                              v-for="(pl, idx) in paymentList?.summary"
                              :key="idx"
                            >
                              <div>
                                <p class="text-dark text-sm detail-label">
                                  {{ pl.skillName }}
                                </p>
                              </div>
                              <div class="amounts ml-auto text-right">
                                <p class="text-dark text-sm detail-value">
                                  ₦
                                  {{
                                    pl.paymentPerStudent +
                                    " x " +
                                    pl.numStudents
                                  }}
                                  students
                                </p>
                              </div>
                            </div>

                            <hr />
                            <div
                              class="d-flex justify-content-between align-items-center"
                            >
                              <div class="total">
                                <h6 class="text-dark text-sm summary">
                                  Total Amount
                                </h6>
                              </div>
                              <div class="amount-total ml-auto text-right">
                                <h6 class="text-dark text-sm summary">
                                  ₦ {{ paymentList?.totalAmount }}
                                </h6>
                              </div>
                            </div>
                          </div>
                          <div class="alert alert-info text-center" v-else>
                            <h4>
                              No payment available,view playlist for requery...
                            </h4>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-footer">
                  <div
                    class="mt-3 d-flex justify-content-between w-100 align-items-center"
                  >
                    <div>
                      <button
                        @click="previousStep"
                        class="btn btn-outline-success"
                      >
                        <i class="fa fa-arrow-left mr-2"></i>
                        Back
                      </button>
                    </div>
                    <div>
                      <button
                        @click="nextStep"
                        class="btn btn-success mr-auto float-right"
                        style="background: #118e34 !important"
                        v-if="paymentList?.summary?.length > 0"
                      >
                        Make Payment <i class="fa fa-arrow-right ml-2"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-if="currentStep === 5">
          <div class="card">
            <div class="payment-success-container">
              <div class="success-content">
                <div class="success-icon">
                  <i
                    class="fa fa-print"
                    style="color: #28a745; font-size: 48px"
                  ></i>
                </div>
                <h1 class="success-title">Payment Successful!</h1>
                <p class="success-message">
                  Your certification application has been submitted
                  successfully.
                </p>
                <div class="transaction-details">
                  <div class="detail-row">
                    <span class="detail-label">Transaction ID:</span>
                    <span class="detail-value">{{ transactionId }}</span>
                  </div>
                  <div class="detail-row">
                    <span class="detail-label">Amount Paid:</span>
                    <span class="detail-value">{{ amountPaid }}</span>
                  </div>
                </div>
                <button class="print-receipt-btn" @click="printReceipt">
                  <i class="fa fa-print"></i> Print Receipt
                </button>
              </div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
    <b-modal
      id="transaction-history"
      size="xl"
      hide-footer
      title="Transaction History"
    >
      <PayHistory :my_modal="this.$bvModal" />
    </b-modal>
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import PayHistory from "./PayHistory.vue";

import AddStudentModal from "./Partials/AddStudentModal.vue";

import toastr from "toastr";

import VueElementLoading from "vue-element-loading";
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
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    AddStudentModal,
    PayHistory,
  },
  data() {
    return {
      heading: "Skills Qualification",
      subheading: "Skills Qualification Overview",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      trainCenter: { data: [] },
      current: {},
      loading: false,
      trainCenterAnalytic: {},
      currentPg: false,
      currentStep: 1,
      filters: {
        status: "approve",
      },
      selectedFile: false,
      expiryDate: "",
      cvv: "",
      cardNumber: "",
      transactionId: "OGSQ-2025-001234",
      amountPaid: "₦20,000",
      skill_areas: [],
      students: [],
      certificationName: "ICT & RELATED",
      selectedSkillArea: [],
      selectedSkillAreaFiltered: [],
      paymentList: {},
      student_user_ids: [],
    };
  },
  methods: {
    filterSelectedSkillAreas() {
      this.selectedSkillAreaFiltered = this.skill_areas.filter((q) =>
        this.selectedSkillArea.includes(q.sector_id)
      );
    },
    nextStep() {
      if (this.currentStep < 5) {
        if (this.currentStep === 3) {
        //   this.createApplication();
        }

        if (this.currentStep === 4) {
          this.makePayment();
        } else {
          this.currentStep++;
        }
      }
    },
    makePayment() {
      this.$swal({
        icon: "info",
        title:
          "You Are About To Submit This Application, And Continue To Payment",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Submit!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .post("/ogsq/training_center/client/create_transaction", {
              paymentList: this.paymentList,
            })
            .then((res) => {
              this.$inertia
                .post("/ogsq/training_center/client/redirect", {
                  data: res.data.data,
                })
                .then((res) => {
                  console.log(1222);
                  localStorage.removeItem("t32$pdvshs/#");
                })
                .catch((err) => {})
                .finally(() => {
                  this.loading = false;
                });
            })
            .catch((err) => {
              this.$swal(
                "Error",
                err.response?.data?.message || "Something went wrong",
                "error"
              );
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    createApplication() {
      axios
        .post("/ogsq/training_center/client/register_student_for_cert", {
          students: this.students,
        })
        .then((res) => {
          if (res.status === 200 && res.data.status == true) {
            toastr.success(res.data.message);
            this.student_user_ids = res?.data?.student_user_ids;

            this.students = this.students.map((student, index) => ({
              ...student,
              user_id: this.student_user_ids[index] || null,
            }));

            // this.paymentList = this.calculateTotalPayments(
            //   this.students,
            //   this.skill_areas
            // );
          }
        })
        .catch((err) => {
          this.$swal(
            "Error",
            err.response?.data?.message || "Something went wrong",
            "error"
          );
        })
        .finally(() => {
          this.loading = false;
        });
    },

    previousStep() {
      if (this.currentStep > 1) {
        this.currentStep--;
      }
    },
    formatExpiryDate() {
      let value = this.expiryDate.replace(/\D/g, "").slice(0, 4);
      if (value.length > 2) {
        value = value.slice(0, 2) + "/" + value.slice(2);
      }
      this.expiryDate = value;
    },
    printReceipt() {
      window.print();
    },

    fetchCoordinatorSkillArea() {
      this.loading = true;

      axios
        .get(
          this.route(
            "ogsq.training_center.client.coordinator_organization_skill_area"
          )
        )
        .then((res) => {
          if (res.data.status) {
            this.skill_areas = res.data.data;

            if (this.skill_areas.length === 0) {
              toastr.info("No qualifications found for your organization.");
            }
          } else {
            toastr.warning(res.data.message || "No qualifications found");
          }
        })
        .catch((err) => {
          console.error(
            "Error fetching qualifications:",
            err.response?.data || err
          );
          toastr.error(
            "Failed to load qualifications: " +
              (err.response?.data?.message || "Unknown error")
          );
        })
        .finally(() => {
          this.loading = false;
        });
    },
    handleStudentAdded(student) {
      const storageKey = "t32$pdvshs/#";

      const selectedCert = this.skill_areas.find(
        (cert) => cert.skill_area_sector.id === student.skill_area
      );

      if (selectedCert) {
        student.sector_name = selectedCert.skill_area_sector?.sector_name;
        student.sector_id = selectedCert.skill_area_sector?.id;
      }

      let storedStudents = JSON.parse(localStorage.getItem(storageKey)) || [];

      storedStudents.push(student);

      localStorage.setItem(storageKey, JSON.stringify(storedStudents));

      this.students.push(student);

      toastr.success("Student added successfully!");
      this.$bvModal.hide("create-skill_qua");
    },
    deleteStudent(index) {
      this.students.splice(index, 1);
      toastr.danger("Student removed.");
    },
    calculateTotalPayments(students, skill_areas) {
      let studentCountBySkill = students.reduce(
        (acc, { skill_area, user_id }) => {
          acc[skill_area] = (acc[skill_area] || 0) + 1;

          // Store user IDs under each skill area
          acc[`${skill_area}_users`] = acc[`${skill_area}_users`] || [];
          acc[`${skill_area}_users`].push(user_id);

          return acc;
        },
        {}
      );

      let totalAmount = 0;
      let summary = skill_areas
        .map(({ sector_id, skill_area_sector }) => {
          let numStudents = studentCountBySkill[sector_id] || 0;
          let paymentPerStudent =
            skill_area_sector.skill_area_payments?.[0]?.payment_schedule
              ?.amount || 0;
          let payment_schdule_id =
            skill_area_sector.skill_area_payments?.[0]?.payment_schedule?.id;
          let payment_gateway =
            skill_area_sector.skill_area_payments?.[0]?.payment_schedule
              ?.payment_gateway?.name;
          let total = numStudents * paymentPerStudent;

          let user_ids = studentCountBySkill[`${sector_id}_users`] || [];

          if (numStudents > 0) {
            totalAmount += total;
            return {
              skillName: skill_area_sector.sector_name,
              paymentPerStudent,
              numStudents,
              total,
              payment_schdule_id,
              payment_gateway,
              user_ids,
            };
          }
        })
        .filter(Boolean);

      return { summary, totalAmount };
    },
  },
  created() {
    if (this.currentStep === 2 && this.skill_areas.length === 0) {
      this.fetchCoordinatorSkillArea();
    }
  },
  watch: {
    currentStep(newStep) {
      if (newStep === 2 && this.skill_areas.length === 0) {
        this.fetchCoordinatorSkillArea();
      }
    },
  },
  computed: {},
  mounted() {
    const storageKey = "t32$pdvshs/#";
    const storedStudents = JSON.parse(localStorage.getItem(storageKey)) || [];
    this.students = storedStudents;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
/* .summary {
	font-size: 1.15rem;
	font-weight: 600;
}

h6 {
	font-size: 0.5rem;
	font-weight: 400;
} */

.summary {
  font-size: 1.15rem;
  font-weight: 600;
}

h6 {
  font-size: 0.5rem;
  font-weight: 400;
}

.amounts,
.amount-total {
  margin-left: auto;
  text-align: right;
}

.amounts h6,
.amount-total h6 {
  margin-left: 0;
  padding-left: 0;
}

/* .d-flex {
  width: 100%;
} */

.transaction-details,
.card-details,
.card-expiry-date {
  padding: 0;
}

/* .card-body {
  padding: 0;
} */

.custom-checkbox {
  width: 18px;
  height: 18px;
  border: 1px solid #000;
  border-radius: 4px;
  accent-color: #118e34;
}

.custom-border {
  border: 0.85px solid #000000;
  border-radius: 8.52px;
  padding: 8px;
  display: flex;
  align-items: center;
}

.step-progress {
  padding: 20px 0;
}

.steps {
  display: flex;
  justify-content: space-between;
  position: relative;
}

.steps::before {
  content: "";
  position: absolute;
  top: 20px;
  left: 25%;
  right: 25%;
  height: 2px;
  /* background: #e9ecef; */
  z-index: 0;
}

.step {
  position: relative;
  z-index: 1;
  /* background: white; */
  padding: 0 20px;
  text-align: center;
  width: 200px;
}

.step-number {
  width: 40px;
  height: 40px;
  background: #e9ecef;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 10px;
  color: #6c757d;
}

.step.active .step-number {
  background: #28a745;
  color: white;
}

.step-title {
  font-size: 14px;
  color: #6c757d;
}

.step.active .step-title {
  color: #28a745;
}

.upload-area {
  background: #f8f9fa;
}

.custom-file-label {
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.buttons {
  display: flex;
  justify-content: space-between;
}

.card-expiry-date {
  display: flex;
  justify-content: space-between;
  width: 100%;
}

.card-no,
.card-cvv ml-auto {
  flex: 1;
  display: flex;
  flex-direction: column;
}

.expiry-input,
.cvv-input {
  width: 100%;
  padding: 15px;
  font-size: 16px;
  margin-top: 5px;
  box-sizing: border-box;
}

.card-det {
  height: 35px;
}

.expiry-input {
  text-align: center;
}

.payment-success-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background-color: #f8f9fa;
  padding: 20px;
}

.success-content {
  background-color: #ffffff;
  border-radius: 8px;
  padding: 40px;
  text-align: center;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  max-width: 500px;
  width: 100%;
}

.success-icon {
  margin-bottom: 20px;
}

.success-title {
  font-size: 24px;
  font-weight: bold;
  color: #333;
  margin-bottom: 10px;
}

.success-message {
  font-size: 16px;
  color: #666;
  margin-bottom: 20px;
}

.transaction-details {
  margin-bottom: 20px;
  text-align: left;
}

.detail-row {
  display: flex;
  justify-content: space-between;
  padding: 10px 0;
  border-bottom: 1px solid #eee;
}

.detail-label {
  font-weight: bold;
  color: #333;
}

.detail-value {
  color: #666;
}

.print-receipt-btn {
  background-color: #28a745;
  color: white;
  border: none;
  padding: 10px 20px;
  border-radius: 4px;
  cursor: pointer;
  font-size: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto;
  width: 150px;
}

.print-receipt-btn:hover {
  background-color: #218838;
}

.print-receipt-btn i {
  margin-right: 8px;
}
</style>
