<template>
  <div class="main-card card">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <form @submit.prevent="submitForm">
      <div class="card-body">
        <div class="row">
          <div class="col-md-11 mb-1"></div>
          <div class="col-md-1 mb-1">
            <button
              type="button"
              class="btn btn-primary btn-sm float-right"
              @click="toggleEdit()"
            >
              Edit?
            </button>
          </div>
          <div class="col-md-12 mb-2">
            <h6 class="text-success">Organization Info</h6>
            <div class="row">
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Organization Name</span>
                  </div>
                  <input
                    placeholder="Input Organization Name"
                    type="text"
                    class="form-control"
                    v-model="form.org_name"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Organization Phone</span>
                  </div>
                  <input
                    placeholder="Input Organization Name"
                    type="text"
                    class="form-control"
                    v-model="form.phone"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Organization Email</span>
                  </div>
                  <input
                    placeholder="Input Organization Email"
                    type="text"
                    class="form-control"
                    v-model="form.email"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="form.lga_id"
                    :disabled="disabled"
                  >
                    <option value="">-- choose one --</option>
                    <option
                      v-for="(lg, index) in lgas"
                      :key="index"
                      :value="lg.id"
                    >
                      {{ lg.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >No of Classrooms Available</span
                    >
                  </div>
                  <input
                    placeholder="Input No of Classrooms Available"
                    type="text"
                    class="form-control"
                    v-model="form.available_classroom"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >No of Offices Available</span
                    >
                  </div>
                  <input
                    placeholder="Input No of Offices Available"
                    type="text"
                    class="form-control"
                    v-model="form.available_office"
                    :disabled="disabled"
                  />
                </div>
              </div>

              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Address</span>
                  </div>
                  <textarea
                    class="form-control"
                    rows="2"
                    id="address"
                    v-model="form.address"
                    :disabled="disabled"
                  ></textarea>
                </div>
              </div>
              <div class="col-md-6 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >Is the training Location Owned, Leased or Rented</span
                    >
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.property_status"
                    :disabled="disabled"
                  >
                    <option value="">--Select Property Status--</option>
                    <option value="owned">Owned</option>
                    <option value="leased">Leased</option>
                    <option value="rented">Rented</option>
                  </select>
                </div>
              </div>
              <div class="col-md-12 mt-2 mb-1">
                  <h6 class="text-success">Organization Documents</h6>
                  <div class="p-2 alert alert-info">
                <button v-if="form.cac_certificate" type="button" @click="openDocumentPreview(form.cac_certificate, 'CAC Certificate')" class="btn btn-sm btn-outline-success m-1 cert-btn">View CAC Certificate</button>
              <span v-if="!form.cac_certificate">No organization documents uploaded.</span>
                  </div>
              </div>
              <div class="col-md-12 mt-2 mb-1">
                <h6 class="text-success">
                  Organization Facilities available in the Centre
                </h6>
                <div class="p-2 alert alert-info">
                  <div class="row">
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="generator">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="generator"
                            name="generator"
                            value="generator"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong>Generator</strong>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="reception">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="reception"
                            name="reception"
                            value="reception"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong>Reception Area</strong>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="water">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="water"
                            name="water"
                            value="water"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong>Water Facility</strong>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="water">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="water"
                            name="water"
                            value="water"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong>Toilet Facilities</strong>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="library">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="library"
                            name="library"
                            value="library"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong>Solar</strong>
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="classroom">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="classroom"
                            name="classroom"
                            value="classroom"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong
                            >Class room that can accommodate 25 students</strong
                          >
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="whiteboard">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="whiteboard"
                            name="whiteboard"
                            value="whiteboard"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong
                            >White / BLACK Board available in each
                            classroom</strong
                          >
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="classroomCount">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="classroomCount"
                            name="classroomCount"
                            value="classroomCount"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong
                            >Fully equipped Workshop as per QSF requirements for
                            the trade</strong
                          >
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="ventilation">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="ventilation"
                            name="ventilation"
                            value="ventilation"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong
                            >Ventilation with light and fans available in each
                            class room</strong
                          >
                        </label>
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="form-check">
                        <label class="form-check-label" for="workshop">
                          <input
                            type="checkbox"
                            class="form-check-input"
                            id="workshop"
                            name="workshop"
                            value="workshop"
                            v-model="form.selectedFacilities"
                            checked
                            :disabled="disabled"
                          />
                          <strong
                            >50% equipped workshop as per NSQF requirements for
                            the trade</strong
                          >
                        </label>
                      </div>
                    </div>
                     <div class="col-md-6 mb-2">
                        <div class="form-check">
                           <label class="form-check-label" for="national_grid">
                           <input
                              type="checkbox"
                              class="form-check-input"
                              id="national_grid"
                              name="national_grid"
                              value="national_grid"
                              v-model="form.selectedFacilities"
                              :disabled="disabled"
                              />
                           <strong>National Grid</strong>
                           </label>
                        </div>
                     </div>
                     <div class="col-md-6 mb-2">
                        <div class="form-check">
                           <label class="form-check-label" for="portfolio_cabinet">
                           <input
                              type="checkbox"
                              class="form-check-input"
                              id="portfolio_cabinet"
                              name="portfolio_cabinet"
                              value="portfolio_cabinet"
                              v-model="form.selectedFacilities"
                              :disabled="disabled"
                              />
                           <strong>Portfolio Cabinet</strong>
                           </label>
                        </div>
                     </div>
                     <div class="col-md-6 mb-2">
                        <div class="form-check">
                           <label class="form-check-label" for="safety_equipment">
                           <input
                              type="checkbox"
                              class="form-check-input"
                              id="safety_equipment"
                              name="safety_equipment"
                              value="safety_equipment"
                              v-model="form.selectedFacilities"
                              :disabled="disabled"
                              />
                           <strong>Safety Equipment</strong>
                           </label>
                        </div>
                     </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12 mb-2">
            <h6 class="text-success">Coordinator Person Info</h6>
            <div class="row">
              <div class="col-md-4 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Coordinator First Name</span>
                  </div>
                  <input
                    placeholder="Input Coordinator"
                    type="text"
                    class="form-control"
                    v-model="form.coordinator.fname"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-4 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Coordinator Last Name</span>
                  </div>
                  <input
                    placeholder="Input Coordinator"
                    type="text"
                    class="form-control"
                    v-model="form.coordinator.lname"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-4 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >Coordinator Middle Name</span
                    >
                  </div>
                  <input
                    placeholder="Input Coordinator"
                    type="text"
                    class="form-control"
                    v-model="form.coordinator.mname"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-4 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Coordinator Email</span>
                  </div>
                  <input
                    placeholder="Input Coordinator"
                    type="text"
                    class="form-control"
                    v-model="form.coordinator.email"
                    :disabled="disabled"
                  />
                </div>
              </div>
              <div class="col-md-4 mt-2 mb-1">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Gender</span>
                  </div>
                  <select
                    name=""
                    class="form-control custom-select"
                    v-model="form.coordinator.sex"
                    :disabled="disabled"
                  >
                    <option value="">--Select Gender--</option>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mt-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text"
                      >Coordinator Phone Number</span
                    >
                  </div>
                  <input
                    placeholder="Input Coordinator"
                    type="text"
                    class="form-control"
                    v-model="form.coordinator.phone"
                    :disabled="disabled"
                  />
                </div>
              </div>
            </div>
            <div class="p-2 alert alert-info mt-2">
              <h6 class="text-success">Coordinator Documents</h6>
              <button v-if="form.qaa_certificate" type="button" @click="openDocumentPreview(form.qaa_certificate, 'Level 1 QAA Certificate')" class="btn btn-sm btn-outline-success m-1 cert-btn">View Level 1 QAA Certificate</button>
              <span v-if="!form.qaa_certificate">No documents uploaded for coordinator.</span>
              </div>
          </div>
          <div class="col-md-12 mb-2">
            <h6 class="text-success">Selected Trade</h6>
            <!-- <div class="row">
              <div class="col-md-6"></div>
              <div class="col-md-6 float-right">
                <button
                  class="btn btn-sm btn-alternate"
                  @click="addNewEquipment"
                >
                  + Add New
                </button>
              </div>
            </div> -->
            <div class="alert alert-success p-2">
              <div class="row">
                <div
                  class="col-md-12"
                  v-for="(t_s, idx) in form.trade_selection"
                  :key="idx"
                >
                  <div class="alert" :class="getRandomAlertClass()">
                    <div class="row">
                      <div class="col-md-12 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Skill Area</span>
                          </div>
                          <select
                            class="form-control custom-select"
                            v-model="t_s.sector_id"
                            @change="getSkillAreaQualification(t_s)"
                            :disabled="true"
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
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="row">
                          <div
                            class="col-md-6 mb-2"
                            v-for="(qlf, index) in t_s.qualifications || []"
                            :key="index"
                          >
                            <div class="form-check">
                              <label class="form-check-label" :for="qlf?.id">
                                <input
                                  type="checkbox"
                                  class="form-check-input"
                                  :disabled="disabled"
                                  :id="qlf?.id"
                                  :name="qlf?.id"
                                  :value="qlf?.id"
                                  @change="
                                    toggleQualification(t_s.qualification, qlf)
                                  "
                                  :checked="
                                    t_s?.qualification?.some(
                                      (q) => q.id === qlf.id
                                    ) || false
                                  "
                                />
                                <strong>{{ qlf.qualification_name }}</strong>
                              </label>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text"
                              >List the available Equipment for the proposed
                              Trade</span
                            >
                          </div>
                          <input
                            placeholder="Input Quantity physically available at the training location"
                            type="text"
                            class="form-control"
                            v-model="t_s.equipment_list"
                            :disabled="disabled"
                          />
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text"
                              >Quantity as per the Training Guide</span
                            >
                          </div>
                          <input
                            placeholder="Input Quantity as per the Training Guide"
                            type="text"
                            class="form-control"
                            v-model="t_s.quanity_per_training_guide"
                            :disabled="disabled"
                          />
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text"
                              >Quantity physically available at the training
                              location</span
                            >
                          </div>
                          <input
                            placeholder="Input Quantity physically available at the training location"
                            type="text"
                            class="form-control"
                            v-model="
                              t_s.quanity_physically_available_at_the_location
                            "
                            :disabled="disabled"
                          />
                        </div>
                      </div>
                      <div class="col-md-12 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text"
                              >Does your organization agree to ensure the
                              availability of all the tools & equipment required
                              as per the relevant training guide during the
                              training program?</span
                            >
                          </div>
                          <input
                            placeholder="Input Quantity physically available at the training location"
                            type="text"
                            class="form-control"
                            v-model="
                              t_s.organization_agreement_ensure_tools_and_equipment_required
                            "
                            :disabled="disabled"
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-12 mb-2">
            <h6 class="text-success">Staff List</h6>

            <div class="table-responsive-sm">
              <table class="table table-striped table-bordered">
                <thead class="thead">
                  <tr>
                    <th>FullName</th>
                    <th>email</th>
                    <th>position</th>
                    <th>qualification</th>
                    <th>Staff Category</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody class="tbody">
                  <tr v-for="(stf, idx) in form.staff || []" :key="idx">
                    <td>
                      {{
                        stf.user.lname +
                        " " +
                        stf.user.fname +
                        (stf.user.mname ? " " + stf.user.mname : "")
                      }}
                    </td>
                    <td>
                      {{ stf.user.email }}
                    </td>
                    <td>
                      {{ stf.position }}
                    </td>
                    <td>
                      {{ stf.qualification }}
                    </td>
                    <td>{{ formatCategory(stf.staff_category) }}</td>
                    <td>
                      <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                      >
                        <span slot="button-content">
                          <font-awesome-icon icon="th" />
                        </span>
                        <b-dropdown-item @click="openViewCertificatesModal(stf)"
                          >View Certificates</b-dropdown-item
                        >
                        <b-dropdown-divider></b-dropdown-divider>
                        <b-dropdown-item @click="openEditStaffModal(stf)"
                          >Edit Staff</b-dropdown-item
                        >
                      </b-dropdown>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
          Cancel
        </button>
        <button
          type="submit"
          class="btn btn-primary btn-sm"
          :disabled="disabled"
        >
          Update Requested Train Center
        </button>
      </div>
    </form>
     <b-modal
      id="edit-staff-modal"
      size="xl"
      hide-footer
      title="Edit Staff Information"
    >
      <EditStaffModal
        v-if="editingStaff"
        :staff="editingStaff"
        @close="$bvModal.hide('edit-staff-modal')"
        @staff-updated="handleStaffUpdated"
      />
    </b-modal>
     <b-modal
      id="view-certificates-modal"
      size="lg"
      hide-footer
      title="View Staff Certificates"
    >
      <ViewCertificatesModal
        v-if="viewingStaff"
        :staff="viewingStaff"
        @close="$bvModal.hide('view-certificates-modal')"
      />
    </b-modal>
    <b-modal
      id="view-document-modal"
      size="lg"
      hide-footer
      :title="documentPreviewTitle"
    >
      <div v-if="documentToPreview" class="document-viewer my-3">
        <div class="d-flex justify-content-end mb-2">
            <a :href="documentToPreview" download class="btn btn-sm btn-success mr-2">Download</a>
        </div>
        <img v-if="isImage(documentToPreview)" :src="documentToPreview" class="img-fluid" alt="Document Preview">
        <object v-else-if="isPdf(documentToPreview)" :data="documentToPreview" type="application/pdf" width="100%" height="500px">
            <p>Your browser does not support PDFs. <a :href="documentToPreview">Download the PDF</a>.</p>
        </object>
        <div v-else class="alert alert-warning">
            Preview is not available for this file type. <a :href="documentToPreview" target="_blank">Download the file</a> to view it.
        </div>
      </div>
      <button class="mt-3 btn btn-secondary" @click="$bvModal.hide('view-document-modal')">Close</button>
    </b-modal>
  </div>
</template>
      <script>
import VueMask from "v-mask";
import toastr from "toastr";
import ImageUpload from "@/Layout/Components/ImageUpload";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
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
import EditStaffModal from "./EditStaffModal.vue";
import ViewCertificatesModal from "./ViewCertificatesModal.vue";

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
    VueMask,
    ImageUpload,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    EditStaffModal,
    ViewCertificatesModal,
  },
  props: ["my_modal", "current"],
  data() {
    return {
      form: this.current,
      loading: false,
      filters: {},
      errors: {},
      lgas: {},
      skill_area: {},
      qualifications: [],
      disabled: true,
      editingStaff: null,
      viewingStaff: null,
      documentToPreview: null,
      documentPreviewTitle: '',
    };
  },
  methods: {
    refreshData() {
      this.$inertia.get(
        `/ogsq/training_center`,
        {
          id: this.training_center.id,
          status: this.training_center.status,
        },
        {
          preserveState: true,
          preserveScroll: true,
          onSuccess: (page) => {
            this.staffs = page.props.training_center.staff;
          },
        }
      );
    },
    getRandomAlertClass() {
      const alertClasses = [
        "alert-primary",
        "alert-success",
        "alert-danger",
        "alert-warning",
        "alert-info",
      ];
      return alertClasses[Math.floor(Math.random() * alertClasses.length)];
    },
    formatCategory(category) {
        if (!category) return 'N/A';
        const formatted = category.replace(/_/g, ' ').replace(/ceo/i, 'CEO').replace(/qaa/i, 'QAA').replace(/iqam/i, 'IQAM');
        return formatted.replace(/\b\w/g, l => l.toUpperCase());
    },
    openViewCertificatesModal(staff) {
        this.viewingStaff = staff;
        this.$bvModal.show('view-certificates-modal');
    },
    openEditStaffModal(staff) {
        this.editingStaff = staff;
        this.$bvModal.show('edit-staff-modal');
    },
    handleStaffUpdated(updatedStaff) {
        const index = this.form.staff.findIndex(s => s.id === updatedStaff.id);
        if (index !== -1) {
            this.form.staff.splice(index, 1, updatedStaff);
        }
        this.$bvModal.hide('edit-staff-modal');
    },
    openDocumentPreview(url, title) {
      this.documentToPreview = url;
      this.documentPreviewTitle = title;
      this.$bvModal.show('view-document-modal');
    },
    isImage(url) {
        if (!url) return false;
        const extension = url.split('.').pop().toLowerCase();
        return ['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(extension);
    },
    isPdf(url) {
        if (!url) return false;
        return url.toLowerCase().endsWith('.pdf');
    },
    submitForm() {
      //   return console.log(this.form, 837373);

      this.loading = true;
      axios
        .put(
          "/ogsq/training_center/update-train-center/" + this.form.id,
          this.form
        )
        .then((res) => {
          this.loading = false;
          this.my_modal.hide("edit-train-center");
          this.$emit("dcreate");
          toastr.success("Train Center updated successfully.");
        })
        .catch((err) => {
          this.loading = false;
          this.errors = err.response?.data?.errors || {};
        })
        .finally(() => {});
    },
    toggleEdit() {
      this.disabled = !this.disabled;
    },
    closeMe() {
      this.my_modal.hide("edit-train-center");
    },
    getAllLga() {
      axios
        .get("/api/state/lgas")
        .then((res) => {
          this.lgas = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getSkillAreaQualification(t_s) {
      axios
        .get("/ogsq/skill_area_qualification/" + t_s?.sector_id)
        .then((res) => {
          this.$set(t_s, "qualifications", res?.data?.data || []);
        })
        .catch((err) => {})
        .finally(() => {});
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
    toggleQualification(qualificationList, qlf) {
      const index = qualificationList.findIndex((q) => q.id === qlf.id);
      if (index !== -1) {
        qualificationList.splice(index, 1);
      } else {
        qualificationList.push(qlf);
      }
    },
  },
  watch: {
    current(newVal) {
      this.form = { ...newVal };
      let parsed = newVal.facilities;
      this.form.selectedFacilities = [...parsed];
    },
  },

  mounted() {
    this.getAllLga();
    let parsed = this.current.facilities;
    // let parsed = JSON.parse(this.current.facilities);
    this.current.selectedFacilities = [...parsed];

    this.$nextTick(() => {
      this.current.trade_selection.forEach((element) => {
        this.$set(element, "qualifications", []);
        this.getSkillAreaQualification(element);
      });
    });

    this.fetchSkillArea();
  },
};
</script>
<style scoped>
  .cert-btn {
    background-color: #17a2b8;
    color: white !important;
    margin: .125rem .5rem;
    border-radius: .25rem;
    text-align: center;
  }
  </style>
  
  
      