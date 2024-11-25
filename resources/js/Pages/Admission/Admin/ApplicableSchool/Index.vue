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
              Manage Applicable Schools for
            </div>
          </div>
          <div class="card-body">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />

            <div class="row my-3">
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.lga"
                    @change="getAllApplicableSchool(filters)"
                  >
                    <option value="">-- choose one --</option>
                    <option
                      v-for="(lg, index) in localGovt"
                      :key="index"
                      :value="lg.id"
                    >
                      {{ lg.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_type"
                    @change="getAllApplicableSchool(filters)"
                  >
                    <option value="">-- choose type --</option>
                    <option
                      v-for="(sc, i) in school_type"
                      :key="i"
                      :value="sc.id"
                    >
                      {{ sc.type }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Cat.</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.categories"
                    @change="getAllApplicableSchool(filters)"
                  >
                    <option value="">-- choose type --</option>
                    <option value="public">Public</option>
                    <option value="aprivate">A.Private</option>
                    <option value="uprivate">U.Private</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <!-- <div class="input-group-prepend">
                    <span class="input-group-text">Search School</span>
                  </div> -->
                  <input
                    type="text"
                    v-model="filters.search"
                    class="form-control"
                    id=""
                    placeholder="Search by school name, school code"
                  />
                  <div class="input-group-append">
                    <button
                      class="btn btn-primary"
                      @click="getAllApplicableSchool(filters)"
                    >
                      search
                    </button>
                  </div>
                </div>
              </div>
              <!-- <div class="col-md-2 my-3">
                <b-dropdown
                  no-flip
                  text="Export Data"
                  class="mb-2 mr-2"
                  variant="primary"
                >
                  <button
                    type="button"
                    tabindex="0"
                    class="dropdown-item"
                    @click="excelExport(filters)"
                  >
                    As Excel
                  </button>
                </b-dropdown>
              </div> -->
            </div>
            <div class="row">
              <div class="col-md-12">
                <!-- <div class="text-right my-3" v-if="filters.lga">
                  Select All
                  <input
                    type="checkbox"
                    v-model="selectAll"
                    ref="rolesSelected"
                    @change="calcSelected"
                  />

                  <button
                    class="btn btn-primary btn-sm mx-3"
                    @click="SubmitAllSchools"
                  >
                    Enable
                  </button>
                  <button
                    class="btn btn-danger btn-sm mx-3"
                    @click="removeAllSchools"
                  >
                    Disable
                  </button>
                </div> -->
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">School Details</th>
                      <th width="10%">
                        Select
                        <input
                          v-if="filters.lga"
                          type="checkbox"
                          v-model="selectAll"
                          ref="rolesSelected"
                          @change="calcSelected"
                        />
                      </th>
                      <th width="10%">Status</th>
                      <th width="18%">
                        Actions &nbsp;
                        <button
                          v-if="filters.lga"
                          class="btn btn-primary btn-sm mx-1"
                          @click="SubmitAllSchools"
                        >
                          Enable
                        </button>
                        <button
                          v-if="filters.lga"
                          class="btn btn-danger btn-sm mx-1"
                          @click="removeAllSchools"
                        >
                          Disable
                        </button>
                      </th>
                      <th width="5%" v-if="apptypeid.apptype_id == 6">
                        Set Quota
                      </th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(dt, index) in schools.data"
                      :key="index"
                      :class="{ 'table-success': dt.asco_id && dt.asco_id > 0 }"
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
                              ></div>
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
                      <td>
                        <input
                          type="checkbox"
                          v-model="selected"
                          :value="dt.id"
                          number
                          :name="'check' + index"
                          :checked="dt.asco_id"
                          @change="calcSelected"
                        />
                      </td>
                      <td>
                        <div
                          class="badge badge-success"
                          v-if="dt.asco_id && dt.asco_id > 0"
                        >
                          Enabled
                        </div>
                        <div class="badge badge-danger" v-else>Disabled</div>
                      </td>
                      <td>
                        <div
                          class="btn-actions-pane-right text-capitalize actions-icon-btn text-center"
                        >
                          <button
                            type="button"
                            tabindex="0"
                            class="btn btn-sm btn-primary"
                            v-if="!dt.asco_id"
                            @click="enable(dt.id)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Enable School</span>
                          </button>
                          <button
                            v-else
                            type="button"
                            tabindex="0"
                            class="btn btn-sm btn-danger"
                            @click="disable(dt.id)"
                          >
                            <i
                              class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                            ></i>
                            <span>Disable School</span>
                          </button>
                        </div>
                      </td>
                      <td v-if="apptypeid.apptype_id == 6">
                        <div
                          v-if="dt.asco_id && dt.asco_id > 0"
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
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('set-quota');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Set Quota</span>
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
          <div class="card-footer table-responsive">
            <pagination
              :links="schools.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div>
          <b-modal id="set-quota" size="xl" hide-footer :title="text">
            <Quota :school="current" :admission_id="admission_id"> </Quota>
          </b-modal>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import Quota from "./setQuota.vue";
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
    Pagination,
    Quota,
    "font-awesome-icon": FontAwesomeIcon,
  },
  props: {
    admission_id: Number | String,
    apptypeid: Object,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      selected: [],
      filters: {},
      schools: {
        data: [],
      },
      localGovt: {},
      school_type: {},
      school_adm_cat: {},
      current: null,
      text: "",
    };
  },
  methods: {
    // method to get all sessions
    getAllApplicableSchool(filters = null, url = false) {
      this.loading = true;
      this.loading_text = "fetching Sessions please wait..";
      let uri = url
        ? url
        : this.route("admission.applicable_schools", {
            admission_id: this.admission_id,
          });
      axios
        .post(uri, { filter: this.filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getNextPage(k) {
      this.getAllApplicableSchool(this.filters, k);
    },

    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    calcSelected() {
      this.calculateSelected = this.selected;
    },

    SubmitAllSchools() {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title:
          "Have you carefully checked the selected school?, this action will make them eligible to take part in the active Transfer",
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
          axios
            .post(
              route(
                "learners_enrollment.bece.admin.setup.applicable_schools.add_schools",
                {
                  admission_id: this.admission_id,
                }
              ),
              { selectedSchool: this.selected }
            )
            .then((res) => {
              this.getAllApplicableSchool(this.filters);
              toastr["success"]("Operation Successful", "Success");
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
    },
    removeAllSchools() {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title:
          "Have you carefully checked the selected school?, this action will remove schools from taking part in the active Transfer",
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
          axios
            .post(
              route(
                "learners_enrollment.bece.admin.setup.applicable_schools.remove_schools",
                {
                  admission_id: this.admission_id,
                }
              ),
              { selectedSchool: this.selected }
            )
            .then((res) => {
              this.getAllApplicableSchool(this.filters);
              toastr["success"]("Operation Successful", "Success");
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
    },

    enable(id) {
      this.loading = true;
      axios
        .post(
          route(
            "learners_enrollment.bece.admin.setup.applicable_schools.add_schools",
            {
              admission_id: this.admission_id,
            }
          ),
          { selectedSchool: [id] }
        )
        .then((res) => {
          this.getAllApplicableSchool(this.filters);
          toastr["success"]("Operation Successful", "Success");
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    disable(id) {
      this.loading = true;
      axios
        .post(
          route(
            "learners_enrollment.bece.admin.setup.applicable_schools.remove_schools",
            {
              admission_id: this.admission_id,
            }
          ),
          { selectedSchool: [id] }
        )
        .then((res) => {
          this.getAllApplicableSchool(this.filters);
          toastr["success"]("Operation Successful", "Success");
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    setCurrent(schooldata) {
      this.current = schooldata;
      this.text = `Set Quota for ${schooldata.school_name} (${schooldata.school_code})`;
    },
  },

  mounted() {
    this.getAllApplicableSchool();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
  },
  computed: {
    selectAll: {
      get: function () {
        return this.schools.data
          ? this.selected.length == this.schools.data.length
          : false;
      },
      set: function (value) {
        var selected = [];

        if (value) {
          this.schools.data.forEach(function (element) {
            if (!element.cutoff) selected.push(element.id);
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
