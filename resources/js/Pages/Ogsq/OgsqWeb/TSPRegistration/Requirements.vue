<template>
  <div>
    <NavBar />
    <div class="registration-step-three row">
      <!-- Left side - Image -->
      <div class="image-section p-0 m-0 col-lg-6 d-lg-block">
        <img
          src="/assets/images/ogsqimages/electrical_lady.png"
          alt="Registration Image"
          class="registration-image"
          width="100%"
          height="100%"
        />
      </div>

      <!-- Right side - Form -->
      <div class="form-section col-lg-6 p-0 m-0">
        <div class="container-fluid">
          <ProgressBar
            :current-step="3"
            :total-steps="4"
            :completed-steps="completedSteps"
            @navigate="handleNavigation"
          />
          <div class="container">
            <div class="form-content mt-2">
              <div class="form-shadow p-md-3 p-2 mb-2">
                <div
                  class="d-flex justify-content-between align-items-center mb-3"
                >
                  <div>
                    <h2 class="info-title">Trade Selection</h2>
                  </div>
                  <div>
                    <button
                      class="btn btn-sm btn-success float-right"
                      style="background-color: #118e34"
                      @click="addNewEquipment"
                    >
                      + Add New
                    </button>
                  </div>
                </div>

                <div class="equipment-forms-container">
                  <div
                    v-for="(equipment, index) in formData?.additionalEquipment"
                    :key="index"
                    class="equipment-section second mb-3"
                  >
                    <div
                      class="equipment-section first mb-3"
                      :style="{ backgroundColor: getRandomColor(index) }"
                    >
                      <div class="row">
                        <div class="col-md-12 mb-1">
                          <div class="form-group mb-1">
                            <label
                              :for="'skill-' + index"
                              class="d-flex justify-content-between"
                            >
                              <span>
                                Select available Skill area in your Training
                                Centre
                              </span>
                              <span
                                class="mr-auto"
                                @click="removeEquipment(index)"
                                v-if="index != 0"
                              >
                                <font-awesome-icon
                                  icon="trash-alt"
                                  class="btn-outline-danger"
                                />
                              </span>
                            </label>
                            <div class="">
                              <select
                                :id="'skill-' + index"
                                class="form-select inpt"
                                v-model="equipment.skill_area"
                                @change="
                                  getSkillAreaQualification(
                                    equipment.skill_area,
                                    index
                                  )
                                "
                              >
                                <option value="">Select Skill Area</option>
                                <option
                                  :value="sk.id"
                                  v-for="(sk, i) in skill_area"
                                  :key="i"
                                >
                                  {{ sk?.sector_name }}
                                </option>
                              </select>
                              <span
                                v-if="errors[index] && errors[index].skill_area"
                                class="error"
                              >
                                {{ errors[index].skill_area }}
                              </span>
                            </div>
                          </div>
                        </div>
                        <div
                          class="col-md-12 mb-1"
                          v-if="
                            equipment?.qualifications.length > 0 &&
                            equipment.skill_area
                          "
                        >
                          <div class="form-group mb-4">
                            <label for="locationowned"
                              >Select available Qualifications</label
                            >
                            <div
                              class="row"
                              v-if="equipment?.qualifications.length > 0"
                            >
                              <div class="col-md-12">
                                <div class="d-flex flex-wrap">
                                  <div
                                    v-for="(q, i) in equipment?.qualifications"
                                    :key="i"
                                  >
                                    <label
                                      class="form-check-label d-flex align-items-center"
                                      :for="q?.id"
                                    >
                                      <input
                                        type="checkbox"
                                        class="form-check-input custom-checkbox"
                                        :id="q?.id"
                                        v-model="
                                          equipment.selectedQualifications
                                        "
                                        :value="q?.id"
                                      />
                                      <strong class="ml-1 text-capitalize">
                                        {{ q?.qualification_name }}
                                      </strong>
                                    </label>
                                  </div>
                                </div>
                                <span
                                  v-if="
                                    errors[index] &&
                                    errors[index].selectedQualifications
                                  "
                                  class="error"
                                >
                                  {{ errors[index].selectedQualifications }}
                                </span>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-12 mb-1" v-else>
                          <div class="alert alert-info">
                            <h6>
                              List Of Qualification will display when Skill Area
                              is selected
                            </h6>
                          </div>
                        </div>
                        <div class="col-md-12 mb-1">
                          <div class="form-group mb-4">
                            <label for="quantity2"
                              >List the available Equipment for the proposed
                              Trade (seperate list with comma)</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              placeholder=""
                              required
                              v-model="equipment.eqp_available"
                            />
                            <span
                              v-if="
                                errors[index] && errors[index].eqp_available
                              "
                              class="error"
                            >
                              {{ errors[index].eqp_available }}
                            </span>
                          </div>
                        </div>
                        <div class="col-md-12 mb-1">
                          <div class="form-group mb-4">
                            <label for="quantity2"
                              >Quantity physically available at the training
                              location (seperate list with comma)</label
                            >
                            <input
                              type="text"
                              class="form-control"
                              placeholder=""
                              required
                              v-model="equipment.physical_quantity"
                            />
                            <span
                              v-if="
                                errors[index] && errors[index].physical_quantity
                              "
                              class="error"
                            >
                              {{ errors[index].physical_quantity }}
                            </span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div
                class="question-answer-container d-flex justify-content-between align-items-center mb-4"
              >
                <div class="question-box flex-grow-1 me-3">
                  <p class="mb-0">
                    Does your organization agree to ensure the availability of
                    all the tools & equipment required as per the relevant
                    training guide during the training program?
                  </p>
                  <span v-if="errors.answer" class="text-danger">{{
                    errors.answer
                  }}</span>
                </div>
                <div class="answer-box">
                  <button
                    type="button"
                    class="btn btn-success"
                    :class="{
                      'btn-selected': formData?.answer === 'yes',
                      'btn-unselected': formData?.answer !== 'yes',
                    }"
                    @click="setAnswer('yes')"
                  >
                    Yes
                  </button>
                  <button
                    type="button"
                    class="btn btn-outline-success ms-2"
                    :class="{
                      'btn-selected': formData?.answer === 'no',
                      'btn-unselected': formData?.answer !== 'no',
                    }"
                    @click="setAnswer('no')"
                  >
                    No
                  </button>
                </div>
              </div>

              <div class="notes-section p-0 m-0">
                <h6 class="notes-title">Notes:</h6>
                <ol class="mb-0">
                  <li>
                    Separate list is required for each proposed training
                    location.
                  </li>
                  <li>
                    All training facilities will be inspected on the basis of
                    the information provided above.
                  </li>
                </ol>
                <p class="warning-text p-0 mt-0" style="font-weight: 800">
                  False or misleading information will lead to disqualification
                  of the Training Provider.
                </p>
              </div>

              <p class="trainees-info p-0 m-0">
                Training provider must have at least 1 classroom to accommodate
                maximum of 25 trainees each along with practical
                lab/Workshop/Office & Toilet
              </p>

              <div class="navigation-buttons">
                <button
                  type="button"
                  class="btn btn-outline-success"
                  @click="goBack"
                >
                  <img
                    src="/assets/images/ogsqimages/arrowleft.png"
                    alt="Back"
                    class="arrow-icon me-2"
                  />
                  Back
                </button>

                <button
                  type="button"
                  class="btn btn-suces"
                  @click.prevent="handleSubmit()"
                >
                  Next
                  <img
                    src="/assets/images/ogsqimages/arrowright.png"
                    alt="Next"
                    class="arrow-icon ms-2"
                  />
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <Footer />
  </div>
</template>

<script>
import Footer from "../Partials/Footer.vue";
import NavBar from "../Partials/NavBar.vue";
import ProgressBar from "../TSPRegistration/Partials/ProgressBar.vue";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faAngleDown,
  faCalendarAlt,
  faTrashAlt,
  faCheck,
  faFileAlt,
  faCloudDownloadAlt,
  faFileExcel,
  faFilePdf,
  faFileArchive,
  faEllipsisH,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faTrashAlt,
  faCheck,
  faFileAlt,
  faCloudDownloadAlt,
  faFileExcel,
  faFilePdf,
  faFileArchive,
  faEllipsisH
);

export default {
  components: {
    ProgressBar,
    NavBar,
    Footer,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data() {
    return {
      formData: {
        additionalEquipment: [
          {
            skill_area: "",
            qualifications: [],
            selectedQualifications: [],
            eqp_available: "",
            physical_quantity: "",
          },
        ],
        answer: null,
      },
      errors: {},
      skill_area: {},
      qualifications: [],
      bgColor: "#7fff7f1f",
    };
  },

  props: {
    completedSteps: {
      type: Array,
      default: () => [1],
    },
  },

  mounted() {
    this.$nextTick(() => window.scrollTo(0, 0));
    this.fetchSkillArea();

    const savedFormData = localStorage.getItem("t$pdvshs/#");
    if (savedFormData) {
      const parsedData = JSON.parse(savedFormData);
      this.formData = { ...this.formData, ...parsedData };

      if (
        !this.formData.additionalEquipment ||
        !Array.isArray(this.formData.additionalEquipment)
      ) {
        this.formData.additionalEquipment = [
          {
            skill_area: "",
            qualifications: [],
            selectedQualifications: [],
            eqp_available: "",
            physical_quantity: "",
          },
        ];
      }
    }
  },
  watch: {
    formData: {
      deep: true,
      handler(newVal) {
        localStorage.setItem("t$pdvshs/#", JSON.stringify(newVal));
      },
    },
  },
  methods: {
    addNewEquipment() {
      this.formData.additionalEquipment?.push({
        skill_area: "",
        qualifications: [],
        selectedQualifications: [],
        eqp_available: "",
        physical_quantity: "",
      });
    },
    async fetchSkillArea() {
      await axios
        .get("/ogsq/fetch_skill_area_web")
        .then((res) => {
          if (Array.isArray(res?.data?.data) && res.data.data.length > 0) {
            this.skill_area = res.data.data;
            this.formData.additionalEquipment[0].skill_area =
              res?.data?.data[0]?.id || null;

            if (this.formData.additionalEquipment[0].skill_area) {
              this.getSkillAreaQualification(
                this.formData.additionalEquipment[0].skill_area,
                0
              );
            }
          }
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getSkillAreaQualification(skill_area, idx) {
      axios
        .get("/ogsq/skill_area_qualification/" + skill_area)
        .then((res) => {
          this.formData.additionalEquipment[idx].qualifications =
            res?.data?.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    removeEquipment(index) {
      this.formData.additionalEquipment.splice(index, 1);
    },
    goBack() {
      this.$inertia.visit(route("organization_details"));
    },

    validateEquipment(equipment, idx) {
      if (!this.errors[idx]) {
        this.errors[idx] = {};
      }

      if (!equipment.skill_area) {
        this.errors[idx].skill_area = "Skill Area is required";
      }

      if (equipment.selectedQualifications.length === 0) {
        this.errors[idx].selectedQualifications =
          "You Have To Select At Least A Qualification";
      }

      if (!equipment.eqp_available) {
        this.errors[idx].eqp_available = "Prosposed Eqipment is required";
      }
      if (!equipment.physical_quantity) {
        this.errors[idx].physical_quantity =
          "Quantity Quantity physically available at the training location field required";
      }
    },

    setAnswer(value) {
      this.formData.answer = value;
    },

    validateAnswer() {
      if (this.formData?.answer === null) {
        this.errors.answer = "You must choose an option.";
      } else {
        delete this.errors.answer;
      }
    },

    handleSubmit() {
      this.errors = {};

      this.formData.additionalEquipment.forEach((equipment, index) => {
        this.validateEquipment(equipment, index);
      });

      this.$nextTick(() => {
        const firstError = document.querySelector(".error");
        if (firstError) {
          firstError.scrollIntoView({ behavior: "smooth", block: "center" });
        }
      });
      const errorKeys = Object.keys(this.errors).filter(
        (key) => key !== "__ob__"
      );
      const hasRealErrors = errorKeys.some(
        (key) => Object.keys(this.errors[key]).length > 0
      );

      if (!hasRealErrors) {
        let tradeSelected = {
          organization_agreement: this.formData?.answer,
          tradeData: this.formData.additionalEquipment,
        };
        // this.$emit("step-completed", tradeSelected);

        const storageKey = "t$pdvshs/#";
        let existData = localStorage.getItem(storageKey);

        if (existData) {
          let formData = JSON.parse(existData);

          formData = { ...formData, ...tradeSelected };

          localStorage.setItem(storageKey, JSON.stringify(formData));
        }
        this.$inertia.visit(route("staffing"));
      }
    },
    getRandomColor(index) {
      const colors = [
        "#7fff7f1f",
        "##ff573321",
        "#33ff5721",
        "#5733ff38",
        "##ffd70036",
      ];
      return colors[index % colors.length];
    },
    handleNavigation(step) {
      this.$emit("navigate", step);
    },
  },
};
</script>


<style scoped>
* {
  font-family: "Poppins", sans-serif;
}

.custom-checkbox {
  width: 29px;
  height: 29px;
  border: 3px solid #393939;
  border-radius: 4px;
  cursor: pointer;
  margin-left: 1rem;
  position: relative;
  appearance: none;
  -webkit-appearance: none;
  -moz-appearance: none;
  background-color: transparent;
}

.custom-checkbox:checked {
  background-color: #0e640e;
  border-color: #393939;
}

.custom-checkbox:checked::after {
  content: "\2713";
  position: absolute;
  left: 50%;
  top: 50%;
  transform: translate(-50%, -50%);
  color: white;
  font-size: 20px;
}

input[type="checkbox"].custom-checkbox {
  min-width: 29px;
  min-height: 29px;
  max-width: 29px;
  max-height: 29px;
}

.registration-step-three {
  display: flex;
  width: 100%;
  height: auto;
  background: #edf0f9;
  margin: 0;
  padding: 0;
}

.form-section {
  flex: 1.3;
  display: flex;
  flex-direction: column;
  background-color: #edf0f9;
  height: 100%;
}

/* .form-content {
  width: 100%;
  display: flex;
  flex-direction: column;
  padding: 1rem 2rem;
  height: calc(100vh - 60px);
} */

.first {
  width: 100%;
  margin: 0 auto;
  padding: 0.6rem;
  /* background-color: #7fff7f1f; */
}

.second {
  background: #d4ff7f1f;
}

.deletebtn {
  justify-content: space-between;
}

.info-title {
  font-size: 1.7rem;
  margin-bottom: 0.5rem;
  color: #333;
  font-weight: 400;
}

/* .form-group {
  height: auto;
  margin: 0;
  width: 100%;
} */
.inpt,
.form-select {
  padding: 0.75rem;
  border: 1px solid #393939;
  border-radius: 4px;
  background-color: #edf0f9;
  height: 45px;
  width: 100%;
}

.form-group,
.deletebtn > label {
  font-size: 13px;
}

.form-select {
  background-color: #edf0f9;
}

.select2 {
  background: #d4ff7f1f;
}

.form-shadow {
  background-color: #fff;
  /* width: 90%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  height: 350px; */
}

input {
  background-color: #edf0f9;
  width: 100%;
}

input:focus {
  background-color: #edf0f9;
}

.select2 > input {
  background: #d4ff7f1f;
}

.form-control {
  padding: 0.75rem;
  border: 1px solid #393939;
  border-radius: 4px;
  background-color: #edf0f9;
  height: 45px;
  width: 100%;
}

.error {
  color: red;
  font-size: 0.8rem;
}

.navigation-buttons {
  display: flex;
  justify-content: space-between;
  padding: 1rem 2rem;
  background: #edf0f9;
  border-top: 1px solid #eee;
  margin-top: auto;
}

/* .btn {
  padding: 0.5rem 2rem;
  align-items: center;
  gap: 0.5rem;
} */

/* .btn-outline-success {
  border-color: #28a745;
  color: #118e34;
} */

/* .btn-outline-success:hover {
  background-color: #28a745;
  color: white;
} */

.btn-suces {
  background-color: #118e34;
  color: white;
  border-color: #28a745;
}

.btn-suces:hover {
  background-color: #28a745;
  color: white;
  border-color: #28a745;
}

.btn-add-new {
  background-color: #118e34 !important;
  /* color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  font-size: 0.6rem;
  cursor: pointer;
  margin-right: 1rem; */
}

/* .btn-add-new:hover {
  background-color: #118e34;
  color: white;
} */

.arrow-icon {
  width: 20px;
  height: 20px;
}

.equipment-section {
  width: 100%;
  margin: 0 auto;
  padding: 0.6rem;
  transition: all 0.3s ease;
}

.equipment-forms-container {
  max-height: calc(100vh - 250px);
  overflow-y: auto;
  /* padding: 0 1rem; */
  /* margin-bottom: 1rem; */
}

/* scrollbar styles */
.equipment-forms-container::-webkit-scrollbar {
  width: 6px;
}

.equipment-forms-container::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 3px;
}

.equipment-forms-container::-webkit-scrollbar-thumb {
  background: #cdcdcd;
  border-radius: 3px;
}

.equipment-forms-container::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}

.equipment-title {
  font-size: 1rem;
  color: #666;
  font-weight: 500;
}

.btn-remove {
  background: none;
  border: none;
  padding: 5px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.2s ease;
  color: #dc3545;
}

.btn-remove:hover {
  transform: scale(1.1);
  color: #c82333;
}

.delete-icon {
  width: 20px;
  height: 20px;
}

.equipment-section.second {
  position: relative;
}

.question-answer-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}

.question-box {
  flex-grow: 1;
  margin-right: 1rem;
  background-color: #7fff7f1f;
  padding: 1rem;
  border-radius: 4px;
}

.answer-box {
  display: flex;
  align-items: center;
}

.notes-section {
  margin-bottom: 1.5rem;
}

.notes-title {
  font-weight: 600;
  color: #333;
  margin-bottom: 1rem;
}

.warning-text {
  font-size: 13px;
}

ol {
  padding-left: 0.2rem;
  margin-bottom: 1rem;
  list-style-position: inside;
}

li {
  color: #333;
  font-size: 13px;
  list-style-type: lower-roman;
  line-height: 1.9;
}

.trainees-info {
  background-color: #edf0f9;
  padding: 0 1rem;
  border-radius: 4px;
  color: #666;
  font-size: 13px;
}

.btn-selected {
  background-color: #28a745;
  color: white;
  border: 2px solid #28a745;
}

.btn-unselected {
  background-color: #f8f9fa;
  color: #212529;
  border: 2px solid #ced4da;
}

/* .notes-content {
  padding: 0 33px;
} */

@media (max-width: 1260px) {
  .form-content {
    overflow-y: auto;
  }
}

/* Responsive Design */
@media (max-width: 992px) {
  .registration-step-three {
    flex-direction: column;
    height: auto;
  }

  .image-section {
    height: 300px;
  }

  .form-section {
    height: auto;
  }

  .form-content {
    height: auto;
    /* padding: 1.5rem; */
  }

  .form-group {
    padding: 0;
  }

  .info-title {
    padding: 0 1.5rem;
  }

  .equipment-forms-container {
    max-height: 60vh;
  }

  .navigation-buttons {
    position: static;
    margin-top: 1rem;
  }
}

@media (max-width: 768px) {
  * {
    font-size: 14px;
  }

  /* .form-content {
    padding: 1rem;
  } */

  .form-group {
    margin-bottom: 1rem !important;
    padding: 0;
  }

  .info-title {
    padding: 0 1rem;
    margin-left: 6px !important;
    font-size: 1.2rem;
  }

  .navigation-buttons {
    padding: 1rem;
    flex-direction: column;
    gap: 1rem;
  }

  .equipment-title {
    font-size: 0.9rem;
  }

  .equipment-section {
    width: 100%;
  }

  .delete-icon {
    width: 16px;
    height: 16px;
  }

  .equipment-forms-container {
    padding: 0;
  }

  .question-answer-container {
    flex-direction: column;
    width: 100%;
    margin: 0;
    padding: 0;
  }

  .question-box {
    margin-bottom: 1rem;
    width: 100%;
  }

  /* .notes-content {
    padding: 20px !important;
    font-size: 13px !important;
  } */

  /* .form-shadow {
    background-color: transparent;
  } */
}
</style>

