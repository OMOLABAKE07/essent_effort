<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Available Skills Qualifications
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA Filter</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                    >
                      <option value="">-- choose one --</option>
                      <option
                        v-for="(lg, index) in lgas"
                        :key="index"
                        :value="lg.id"
                      >
                        {{ lg?.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Skill Area</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.skill_area"
                    >
                      <option value="">-- choose one --</option>
                      <option
                        v-for="(lg, index) in lgas"
                        :key="index"
                        :value="lg.id"
                      >
                        {{ lg?.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive-sm"
                  v-if="skillQualification.data.length"
                >
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="30%">Organization</th>
                        <th width="10%">Skill Area</th>
                        <th width="10%">Qualifications</th>
                        <th width="10%">Local Govt.</th>
                        <th width="10%">Coordinator Details</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <!-- <tbody>
                      <tr
                        v-for="(ska, index) in skillQualification.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          {{ ska.sector_name }}
                        </td>
                        <td>
                          {{ ska.skill_area_qualification.length }}
                        </td>
                        <td>
                          {{ ska.created_at | moment("D/M/YYYY") }}
                        </td>
                        <td>
                          {{ ska.updated_at | moment("D/M/YYYY") }}
                        </td>
                        <td>
                          <div class="btn-actions-pane-right actions-icon-btn">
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
                                    setCurrent(ska);
                                    $bvModal.show('edit-skill_qua');
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit/View Qua.</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody> -->
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="skillQualification.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>
<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";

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
      skillQualification: { data: [] },
      filters: {},
      current: {},
      loading: false,
      lgas: {},

      skillQualificationAnalytic: {},

      currentPg: false,
    };
  },
  methods: {
    getPaginatedSkillArea(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("ogsq.skill_area.fetch_skill_area");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.skillQualification = res.data.data;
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
          this.skillQualificationAnalytic = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },

    getNextPage(k) {
      this.getPaginatedSkillArea(this.filters, k);
      this.currentPg = k;
    },
  },
  computed: {},
  mounted() {
    this.getPaginatedSkillArea(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
    
    <style></style>
    