<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Placement Registration for Primary Schools
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="getPaginatedSchools(filters)"
                    >
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="getPaginatedSchools(filters)"
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <button
                    @click="getPaginatedSchools(filters)"
                    type="button"
                    class="btn btn-success"
                  >
                    Search
                  </button>
                </div>
              </div>
              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive"
                  v-if="all_pry_schools.data.length"
                >
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="45%">Basic Info</th>
                        <th width="45%">Secondary schools</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr
                        v-for="(data, index) in all_pry_schools.data"
                        :key="index"
                      >
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="data.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ data.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ data.lga.lganame + " LGA" }} ({{
                                    data.school_category
                                  }})
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ data.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div v-if="data.cachment_areas.length">
                            <span
                              class="badge badge-dark m-1"
                              v-for="(sc, i) in data.cachment_areas"
                              :key="i"
                            >
                              {{ sc.school.school_name }}
                              <!-- <i @click="removeSubject(sc.id, data.id)" style="cursor:pointer" class="ml-2 fa fa-trash"></i> -->
                            </span>
                          </div>
                          <div class="alert alert-danger" v-else>
                            <p>Secondary School not set</p>
                          </div>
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
                              <div v-if="data.is_special == 'no'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('add');
                                    current = data;
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Set Cachment Areas</span>
                                </button>
                              </div>
                              <div v-if="data.is_special == 'yes'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('add-special');
                                    current = data;
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Special School Cachment</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="all_pry_schools.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- MODAL -->
    <b-modal id="add" size="lg" hide-footer title="Add Secondary School">
      <Create
        :my_modal="this.$bvModal"
        :current="current"
        :lgas="lgas"
        @created="getPaginatedSchools(filters)"
      />
    </b-modal>
    <!-- Special cachment -->
    <b-modal id="add-special" size="lg" hide-footer title="Add Flagship School">
      <SpecialPlacement
        :my_modal="this.$bvModal"
        :current="current"
        :lgas="lgas"
        @created="getPaginatedSchools(filters)"
      />
    </b-modal>

    <b-modal id="edit" size="md" hide-footer title="Edit Secondary school">
      <Edit
        :my_modal="this.$bvModal"
        :current="current"
        @edited="getPaginatedSchools(filters)"
      />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import Create from "./Partials/Create";
import SpecialPlacement from "./Partials/SpecialPlacement";
import Edit from "./Partials/Edit";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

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
    Create,
    Edit,
    SpecialPlacement,
    VueElementLoading,
  },
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      heading: "Placement",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      all_pry_schools: { data: [] },
      current: {},
      filters: {},
      lgas: {},
      analyticsLoading: false,
      loading: false,
      session_term: [],
      currentLink: "",
      lgas: [],
    };
  },
  methods: {
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("placements.admin.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          this.all_pry_schools = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
      this.currentLink = k;
    },
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
    removeSubject(secId, pryId) {
      let payload = { secId, pryId };
      this.loading = true;
      axios
        .post(this.route("placements.admin.remove.school"), payload)
        .then((res) => {
          toastr.success("School removed successful");
          this.getPaginatedSchools(this.filters, this.currentLink);
          this.loading = false;
        })
        .catch((err) => {
          toastr.error("Unable to remove school");
          this.loading = false;
        });
    },
  },
  computed: {},
  mounted() {
    this.fetchMoestLgas();
    this.getPaginatedSchools(this.filters);
    this.getSessionTerm();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
