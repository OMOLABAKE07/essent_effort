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
            <div class="step" :class="{ active: currentStep >= 4 }">
              <span class="step-number">4</span>
              <span class="step-title">payment </span>
            </div>
            <div class="step" :class="{ active: currentStep >= 5 }">
              <span class="step-number">5</span>
              <span class="step-title">Receipt </span>
            </div>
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
                  <div class="px-md-5 px-3">
                    <div class="row">
                      <div class="col-md-12">
                        <div class="row">
                          <div class="col-md-6 mb-2">
                            <div class="form-check">
                              <div
                                class="custom-border d-flex align-items-center p-4"
                              >
                                <input
                                  type="checkbox"
                                  class="form-check-input custom-checkbox"
                                  id="check1"
                                  name="option1"
                                  value="something"
                                  checked
                                />
                                <label
                                  class="form-check-label ml-4"
                                  for="check1"
                                >
                                  <h5 class="m-0">
                                    <strong>ICT & Related</strong>
                                  </h5>
                                </label>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <div class="form-check">
                              <div
                                class="custom-border d-flex align-items-center p-4"
                              >
                                <input
                                  type="checkbox"
                                  class="form-check-input custom-checkbox"
                                  id="check1"
                                  name="option1"
                                  value="something"
                                  checked
                                />
                                <label
                                  class="form-check-label ml-4"
                                  for="check1"
                                >
                                  <h5 class="m-0">
                                    <strong>Learning & Development</strong>
                                  </h5>
                                </label>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <div class="form-check">
                              <div
                                class="custom-border d-flex align-items-center p-4"
                              >
                                <input
                                  type="checkbox"
                                  class="form-check-input custom-checkbox"
                                  id="check1"
                                  name="option1"
                                  value="something"
                                  checked
                                />
                                <label
                                  class="form-check-label ml-4"
                                  for="check1"
                                >
                                  <h5 class="m-0">
                                    <strong>Commercial / Office Admin</strong>
                                  </h5>
                                </label>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6 mb-2">
                            <div class="form-check">
                              <div
                                class="custom-border d-flex align-items-center p-4"
                              >
                                <input
                                  type="checkbox"
                                  class="form-check-input custom-checkbox"
                                  id="check1"
                                  name="option1"
                                  value="something"
                                  checked
                                />
                                <label
                                  class="form-check-label ml-4"
                                  for="check1"
                                >
                                  <h5 class="m-0">
                                    <strong>Hospitality</strong>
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
                          class="btn-actions-pane-right text-capitalize actions-icon-btn float-right"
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
                      <div class="col-md-12">
                        <div
                          style="background-color: #f7f7f7; border-radius: 4px"
                          class="p-3 border"
                        >
                          <div class="table-responsive">
                            <table
                              id="studentTable"
                              class="table table-striped table-bordered"
                            >
                              <thead>
                                <tr>
                                  <th>Full Name</th>
                                  <th>Gender</th>
                                  <th>D.O.B</th>
                                  <th>Action</th>
                                </tr>
                              </thead>
                              <tbody></tbody>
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
        <div v-if="currentStep === 4">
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
                      <h4 class="m-0"><b>Payment Details</b></h4>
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
                          <div class="mt-2">
                            <div
                              class="d-flex justify-content-between align-self-center"
                            >
                              <div>
                                <h4 class="text-dark text-sm summary">
                                  ICT & Related
                                </h4>
                              </div>
                              <div class="mr-auto float-right">
                                <h4 class="text-dark text-sm summary">
                                  #10,000 * 2
                                </h4>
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
      </div>
    </div>
  </div>
</template>
      <script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";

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
    };
  },
  methods: {
    withDraw(d) {
      this.$swal({
        icon: "info",
        title: "You Are About To Withdraw This Application",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Withdraw!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          let data = {
            process_status: "withdrawn",
            id: d.id,
          };
          this.loading = true;
          axios
            .put("/ogsq/training_center/process-application/" + data.id, data)
            .then((res) => {
              this.loading = false;
              toastr.success("Application Withdrawn successfully.");
              eventBus.$emit("reload");

              this.getPaginateTrainCenter(this.filters);
            })
            .catch((err) => {
              this.loading = false;
              this.errors = err.response?.data?.errors || {};
            })
            .finally(() => {});
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    getPaginateTrainCenter(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("ogsq.training_center.fetch_train_center");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.trainCenter = res.data.data;
          this.getAnalytics();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    setCurrent(data) {
      this.current = data;
    },
    getAnalytics(filters = null) {
      axios
        .post(this.route("ogsq.skill_area.skill_analytic"), {
          filters: filters,
        })
        .then((res) => {
          this.trainCenterAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginateTrainCenter(this.filters, k);
      this.currentPg = k;
    },
    nextStep() {
      if (this.currentStep < 5) {
        this.currentStep++;
      }
    },
    previousStep() {
      if (this.currentStep > 1) {
        this.currentStep--;
      }
    },
  },
  computed: {},
  mounted() {
    this.getPaginateTrainCenter(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
          
<style scoped>
.summary {
  font-size: 1.15rem;
  font-weight: 500;
}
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
</style>

          