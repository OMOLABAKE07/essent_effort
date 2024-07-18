<template>
  <transition name="fade" mode="out-in">
    <div class="row">
      <div class="col-sm-12">
        <div class="mb-3 card">
          <div class="card-header-tab card-header">
            <div
              class="card-header-title font-size-lg text-capitalize font-weight-normal"
            >
              <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
              Manage Ogun State Technical & Vocational Education Board(OGSTVEB)
            </div>
          </div>
          <div class="card-body">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="row">
              <div class="col-md-12">
                <div class="table-responsive-sm">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="55%">School Details</th>
                        <th width="10%">Cut Off Mark</th>
                        <th width="10%">Quota</th>
                        <th width="10%">Available Quota</th>
                        <th width="10%">Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(dt, index) in schools"
                        :key="index"
                        :class="{
                          'table-success': dt.asco_id && dt.asco_id > 0,
                        }"
                      >
                        <td class="text-muted">{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="dt.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ dt.school_name }} {{ dt.lganame }}
                                </div>
                                <div class="widget-subheading">
                                  {{ dt.type }} ({{ dt.school_category }})
                                </div>
                                <div
                                  class="widget-subheading"
                                  v-if="dt.school_category == 'private'"
                                >
                                  <span v-if="dt.school_abbreviation !== null">
                                    <a
                                      target="_blank"
                                      :href="`http://${dt.school_abbreviation}.moest.ogunstate.gov.ng/`"
                                      >{{
                                        dt.school_abbreviation
                                      }}.moest.ogunstate.gov.ng</a
                                    >
                                  </span>
                                  <button
                                    @click="
                                      current = dt;
                                      $bvModal.show('abbreviation_form');
                                    "
                                    v-else
                                    class="badge badge-dark"
                                    style="background-color: #000000 !important"
                                  >
                                    Create Moest Profile
                                  </button>
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div
                                  class="badge badge-danger"
                                  v-if="dt.school_code"
                                >
                                  {{ dt.school_code }}
                                </div>
                                <br />
                                <div
                                  v-if="
                                    dt.school_category == 'private' &&
                                    dt.school_type_id == 1
                                  "
                                  class="mt-2 badge"
                                  :class="{
                                    'badge-warning':
                                      dt.approval_status == 'ineligible',
                                    'badge-success':
                                      dt.approval_status == 'eligible',
                                  }"
                                >
                                  {{
                                    dt.approval_status == "eligible"
                                      ? "Eligible for placement"
                                      : "Not eligible for placement"
                                  }}
                                </div>
                                <div
                                  class="widget-content-left"
                                  v-if="dt.longitude && dt.latitude"
                                ></div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>{{ dt.cutoff }}</td>
                        <td>{{ dt.quota }}</td>
                        <td>{{ dt.available_quota }}</td>
                        <td>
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
                                  v-if="!dt.asco_id"
                                  @click="enableSchool(dt)"
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Enlist School</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="dt.asco_id > 0"
                                  @click="disableSchool(dt)"
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Delist School</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="dt.asco_id > 0"
                                  @click="
                                    setCurrentSchool(dt);
                                    $bvModal.show('set-quota');
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Set Cut-Off & Quota</span>
                                </button>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  v-if="dt.asco_id > 0"
                                  @click="
                                    setCurrentSchool(dt);
                                    $bvModal.show('manage_school_subject');
                                  "
                                >
                                  <i
                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                  ></i>
                                  <span>Manage School Subject</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
          <div class="d-block text-right card-footer"></div>
        </div>
      </div>
      <b-modal
        id="set-quota"
        hide-footer
        title="Set School Cut Off Mark & Quota"
      >
        <SetQuota
          :my_modal="this.$bvModal"
          @admission-updated="getAllPaginatedAdmission(filters)"
          :current_data="current_school"
        />
      </b-modal>
      <b-modal
        id="manage_school_subject"
        hide-footer
        title="Manage Technical School Subject"
        size="xl"
      >
        <ManageSchoolSubject
          :my_modal="this.$bvModal"
          @admission-updated="getAllPaginatedAdmission(filters)"
          :current_data="current_school"
        />
      </b-modal>
    </div>
  </transition>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import SetQuota from "./Partials/SetCutOff";
import ManageSchoolSubject from "./Partials/ManageSubject.vue";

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
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    SetQuota,
    ManageSchoolSubject,
  },
  props: {
    admission: Object,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      schools: {},
      current_school: {},
      form: {},
      errorMsg: {},
    };
  },
  methods: {
    setCurrentSchool(sch) {
      this.current_school = sch;
    },
    // method to get all sessions
    getAllApplicableSchool() {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.applicable_schools.all_schools",
            {
              admission_id: this.admission.id,
            }
          )
        )
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    enableSchool(school) {
      let data = {
        school_id: school.id,
        session_id: this.admission.session_id,
        admission_id: this.admission.id,
      };
      this.loading = true;
      this.loading_text =
        "Activating School for" +
        this.admission.session_name +
        " " +
        this.admission.session_name +
        " Please with...";
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.applicable_schools.enable_schools"
          ),
          data
        )
        .then((res) => {
          toastr.success(res.data.message);
          eventBus.$emit("school-added-to-admission");
          //   this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
          this.getAllApplicableSchool();
        });
    },
    disableSchool(school) {
      let data = {
        school_id: school.id,
        session_id: this.admission.session_id,
        admission_id: this.admission.id,
      };
      this.loading = true;
      this.loading_text =
        "De-activating School for" +
        this.admission.session_name +
        " " +
        this.admission.session_name +
        " Please with...";
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.applicable_schools.disable_schools"
          ),
          data
        )
        .then((res) => {
          toastr.success(res.data.message);
          eventBus.$emit("school-added-to-admission");
          this.closeMe();
        })
        .catch((err) => {
          toastr["error"](err.response.data.message);
        })
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
          this.getAllApplicableSchool();
        });
    },
  },

  mounted() {
    this.getAllApplicableSchool();
  },
};
</script>

<style>
</style>
