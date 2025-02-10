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
        <ProgressBar
          :current-step="3"
          :total-steps="4"
          :completed-steps="completedSteps"
          @navigate="handleNavigation"
        />

        <div class="form-content p-0">
          <div class="form-shadow my-4">
            <div class="d-flex justify-content-between align-items-center">
              <h2 class="info-title p-0 m-4 mt-2">Equipment</h2>
              <button class="btn btn-add-new" @click="addNewEquipment">
                + Add New
              </button>
            </div>

            <div class="equipment-forms-container">
              <form @submit.prevent="handleSubmit">
                <div
                  v-for="(equipment, index) in additionalEquipment"
                  :key="index"
                  class="equipment-section second mb-4"
                >
                  <div class="equipment-section first mb-4">
                    <div class="row">
                      <div class="col-md-12 mb-2">
                        <div class="form-group mb-4">
                          <label for="locationowned"
                            >Select available Skill area in your Training
                            Centre</label
                          >
                          <div class="">
                            <select
                              class="form-select inpt"
                              v-model="formData.skill_area"
                              @change="
                                getSkillAreaQualification(formData.skill_area)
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
                            <span v-if="errors.isLocationOwned" class="error">{{
                              errors.isLocationOwned
                            }}</span>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group mb-4">
                          <label for="locationowned"
                            >Select available Qualifications</label
                          >
                          <div class="row" v-if="qualifications.length > 0">
                            <div class="col-md-12">
                              <div class="d-flex">
                                <div v-for="(q, i) in qualifications" :key="i">
                                  <label class="form-check-label" :for="q?.id">
                                    <input
                                      type="checkbox"
                                      class="form-check-input custom-checkbox"
                                      :id="q?.id"
                                      v-model="selectedFacilities"
                                      :value="q?.id"
                                      checked
                                    />{{ q?.qualification_name }}
                                  </label>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group mb-4">
                          <label for="quantity2"
                            >List the available Equipment for the proposed
                            Trade</label
                          >
                          <input
                            type="text"
                            class="form-control"
                            placeholder=""
                            required
                            min="1"
                          />
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group mb-4">
                          <label for="quantity2"
                            >Quantity physically available at the training
                            location</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            placeholder=""
                            required
                            min="1"
                          />
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group mb-2 select2">
                          <div class="d-flex deletebtn">
                            <label :for="'equipment' + (index + 2)"
                              >Name of equipment as per Training Guide of the
                              Proposed Trade</label
                            >
                            <span>
                              <button
                                type="button"
                                class="btn-remove"
                                @click="removeEquipment(index)"
                                title="Remove equipment"
                              >
                                <svg
                                  xmlns="http://www.w3.org/2000/svg"
                                  width="16"
                                  height="16"
                                  fill="currentColor"
                                  viewBox="0 0 16 16"
                                  class="delete-icon"
                                >
                                  <path
                                    d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"
                                  />
                                  <path
                                    fill-rule="evenodd"
                                    d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"
                                  />
                                </svg>
                              </button>
                            </span>
                          </div>
                          <input
                            type="text"
                            class="form-control"
                            v-model="equipment.name"
                            placeholder=""
                            required
                          />
                          <span
                            v-if="errors['equipment' + (index + 2) + 'Name']"
                            class="error"
                          >
                            {{ errors["equipment" + (index + 2) + "Name"] }}
                          </span>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group select2 mb-2">
                          <label :for="'quantity' + (index + 2)"
                            >Quantity as per the Training Guide</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            v-model.number="equipment.quantity"
                            placeholder=""
                            required
                            min="1"
                          />
                          <span
                            v-if="
                              errors['equipment' + (index + 2) + 'Quantity']
                            "
                            class="error"
                          >
                            {{ errors["equipment" + (index + 2) + "Quantity"] }}
                          </span>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="form-group select2 mb-2">
                          <label :for="'quantity' + (index + 2)"
                            >Quantity physically available at the training
                            location</label
                          >
                          <input
                            type="number"
                            class="form-control"
                            v-model.number="equipment.quantity2"
                            placeholder=""
                            required
                            min="1"
                          />
                          <span
                            v-if="
                              errors['equipment' + (index + 2) + 'Quantity2']
                            "
                            class="error"
                          >
                            {{
                              errors["equipment" + (index + 2) + "Quantity2"]
                            }}
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <div class="notes-content m-0">
            <!-- Flex container for question and answer -->
            <div
              class="question-answer-container d-flex justify-content-between align-items-center mb-4"
            >
              <!-- Question Box -->
              <div class="question-box flex-grow-1 me-3">
                <p class="mb-0">
                  Does your organization agree to ensure the availability of all
                  the tools & equipment required as per the relevant training
                  guide during the training program?
                </p>
                <span v-if="errors.answer" class="text-danger">{{
                  errors.answer
                }}</span>
              </div>
              <!-- Answer Box -->
              <div class="answer-box">
                <button
                  type="button"
                  class="btn btn-success"
                  :class="{
                    'btn-selected': answer === 'yes',
                    'btn-unselected': answer !== 'yes',
                  }"
                  @click="setAnswer('yes')"
                >
                  Yes
                </button>
                <button
                  type="button"
                  class="btn btn-outline-success ms-2"
                  :class="{
                    'btn-selected': answer === 'no',
                    'btn-unselected': answer !== 'no',
                  }"
                  @click="setAnswer('no')"
                >
                  No
                </button>
              </div>
            </div>

            <!-- Notes Section -->
            <div class="notes-section m-0 p-0">
              <h6 class="notes-title">Notes:</h6>
              <ol class="mb-0">
                <li>
                  Separate list is required for each proposed training location.
                </li>
                <li>
                  All training facilities will be inspected on the basis of the
                  information provided above.
                </li>
              </ol>
              <p class="warning-text p-0 mt-0" style="font-weight: 800">
                False or misleading information will lead to disqualification of
                the Training Provider.
              </p>
            </div>

            <!-- Trainees Info -->
            <p class="trainees-info p-0 m-0">
              Training provider must have at least 1 classroom to accommodate
              maximum of 25 trainees each along with practical
              lab/Workshop/Office & Toilet
            </p>
          </div>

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

            <button type="button" class="btn btn-suces" @click="submitForm">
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

    <Footer />
  </div>
</template>

<script>
import Footer from "../Partials/Footer.vue";
import NavBar from "../Partials/NavBar.vue";
import ProgressBar from "../TSPRegistration/Partials/ProgressBar.vue";

export default {
  components: {
    ProgressBar,
    NavBar,
    Footer,
  },
  data() {
    return {
      additionalEquipment: [{}],
      formData: {
        equipment1: {
          name: "",
          quantity: null,
          quantity2: null,
        },
      },
      selectedFacilities: [],
      errors: {},
      answer: null,
      skill_area: {},
      qualifications: [],
    };
  },

  props: {
    completedSteps: {
      type: Array,
      default: () => [1],
    },
  },

  mounted() {
    window.scrollTo(0, 0);
    this.fetchSkillArea();
  },

  watch: {
    // Watch first equipment fields individually
    "formData.equipment1.name"(newVal) {
      if (newVal) {
        this.clearError("equipment1Name");
      }
    },
    "formData.equipment1.quantity"(newVal) {
      if (newVal) {
        this.clearError("equipment1Quantity");
      }
    },
    "formData.equipment1.quantity2"(newVal) {
      // Changed to match the template
      if (newVal !== null) {
        this.clearError("equipment1Quantity2");
      }
    },
    selectedFacilities() {
      this.validateFacilities();
    },

    // Watch each additional equipment field
    additionalEquipment: {
      deep: true,
      handler(newVal) {
        newVal.forEach((equipment, index) => {
          const prefix = `equipment${index + 2}`;

          // Clear errors when the field has a value
          if (equipment.name) {
            this.clearError(`${prefix}Name`);
          }
          if (equipment.quantity) {
            this.clearError(`${prefix}Quantity`);
          }
          if (equipment.quantity2 !== null) {
            this.clearError(`${prefix}Quantity2`);
          }
        });
      },
    },
  },

  methods: {
    goBack() {
      this.$inertia.visit(route("organization_details"));
    },

    clearError(field) {
      if (this.errors[field]) {
        delete this.errors[field];
      }
    },

    validateEquipment(equipment, prefix = "equipment1") {
      let isValid = true;

      // Validate name
      if (!equipment.name) {
        this.errors[`${prefix}Name`] = "Equipment name is required";
        isValid = false;
      }

      // Validate quantity
      if (!equipment.quantity || equipment.quantity < 1) {
        this.errors[`${prefix}Quantity`] = "Quantity must be at least 1";
        isValid = false;
      }

      // Validate quantity2
      if (equipment.quantity2 === null || equipment.quantity2 < 1) {
        this.errors[`${prefix}Quantity2`] =
          "Available quantity must be at least 1";
        isValid = false;
      } else if (equipment.quantity2 > equipment.quantity) {
        this.errors[`${prefix}Quantity2`] =
          "Available quantity cannot exceed total quantity";
        isValid = false;
      }

      return isValid;
    },

    setAnswer(value) {
      this.answer = value;
      this.clearError("answer");
    },

    validateAnswer() {
      if (this.answer === null) {
        this.errors.answer = "You must choose an option.";
      } else {
        delete this.errors.answer;
      }
    },

    validateFacilities() {
      if (this.selectedFacilities.length === 0) {
        this.errors.facilities = "At least one facility must be selected.";
      } else {
        delete this.errors.facilities;
      }
    },

    submitForm() {
      if (Object.keys(this.errors).length === 0) {
        const formDataWithFacilities = {
          ...this.formData,
          facilities: this.selectedFacilities,
        };
        this.$emit("step-completed", formDataWithFacilities);
        this.handleSubmit();
      }
    },

    handleSubmit() {
      this.errors = {};

      let isValid = true;

      isValid = this.validateEquipment(this.formData.equipment1, "equipment1");

      this.additionalEquipment.forEach((equipment, index) => {
        const equipmentValid = this.validateEquipment(
          equipment,
          `equipment${index + 2}`
        );
        isValid = isValid && equipmentValid;
      });

      this.validateAnswer();
      isValid = isValid && !this.errors.answer;

      if (isValid) {
        const allEquipment = {
          equipment1: this.formData.equipment1,
          ...this.additionalEquipment.reduce((acc, equipment, index) => {
            acc[`equipment${index + 2}`] = equipment;
            return acc;
          }, {}),
        };

        this.$emit("step-completed", allEquipment);
        this.$inertia.visit(route("staffing"));
      } else {
        // Scroll to first error
        this.$nextTick(() => {
          const firstError = document.querySelector(".error");
          if (firstError) {
            firstError.scrollIntoView({ behavior: "smooth", block: "center" });
          }
        });
      }
    },

    addNewEquipment() {
      this.additionalEquipment.push({
        name: "",
        quantity: null,
        quantity2: null,
      });
    },

    removeEquipment(index) {
      this.additionalEquipment.splice(index, 1);

      // Clear errors for removed equipment
      const prefix = `equipment${index + 2}`;
      this.clearError(`${prefix}Name`);
      this.clearError(`${prefix}Quantity`);
      this.clearError(`${prefix}Quantity2`);
    },

    handleNavigation(step) {
      this.$emit("navigate", step);
    },
    fetchSkillArea() {
      axios
        .get("/ogsq/fetch_skill_area_web")
        .then((res) => {
          this.skill_area = res?.data?.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getSkillAreaQualification(skill_area) {
      axios
        .get("/ogsq/skill_area_qualification/" + skill_area)
        .then((res) => {
          // console.log(res.data, 6464);

          this.qualifications = res?.data?.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
  },
};
</script>


<style scoped>
* {
  font-family: "Poppins", sans-serif;
}
/* .facility-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0.75rem 1rem;
  border-radius: 4px;
} */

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

/* Ensure consistent sizing across browsers */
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

.form-content {
  width: 100%;
  display: flex;
  flex-direction: column;
  padding: 1rem 2rem;
  height: calc(100vh - 60px);
}

.first {
  width: 100%;
  margin: 0 auto;
  padding: 0.6rem;
  background-color: #7fff7f1f;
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

.form-group {
  height: auto;
  margin: 0;
  width: 100%;
}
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
  padding: 0;
  width: 90%;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  height: 350px;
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

.btn {
  padding: 0.5rem 2rem;
  align-items: center;
  gap: 0.5rem;
}

.btn-outline-success {
  border-color: #28a745;
  color: #118e34;
}

.btn-outline-success:hover {
  background-color: #28a745;
  color: white;
}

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
  background-color: #118e34;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  font-size: 0.6rem;
  cursor: pointer;
  margin-right: 1rem;
}

.btn-add-new:hover {
  background-color: #118e34;
  color: white;
}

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
  padding: 0 1rem;
  margin-bottom: 1rem;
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

.notes-content {
  padding: 0 33px;
}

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
    padding: 1.5rem;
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

  .form-content {
    padding: 1rem;
  }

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

  .notes-content {
    padding: 20px !important;
    font-size: 13px !important;
  }

  .form-shadow {
    background-color: transparent;
  }
}
</style>

