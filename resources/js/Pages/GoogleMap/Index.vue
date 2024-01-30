<template>
  <div class="app-inner-layout">
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="row">
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">
            Schools Geo-Location in Local Gov't / Ogun State
          </div>
          <div class="card-body">
            <table
              class="table table-bordered table-sm table-hover table-striped"
            >
              <thead>
                <tr>
                  <th>School Category</th>
                  <th>Public</th>
                  <th>Private</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(ana, id) in analytics" :key="id">
                  <td>{{ ana.type }}</td>
                  <td>{{ ana.tot_public }}</td>
                  <td>{{ ana.tot_private }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="card card-body mt-3" v-if="current_tag">
          {{ current_tag.school_name }} {{ current_tag.school_code }}
        </div>
      </div>
      <div class="col-md-8">
        <GmapMap
          :center="{ lat: 7.166646, lng: 3.34239 }"
          :zoom="10"
          map-type-id="terrain"
          style="width: 100%; height: 400px"
          streetViewControl="true"
        >
          <GmapMarker
            v-for="(dt, index) in schools.data"
            :key="index"
            :position="{
              lable: dt.school_name + ' ' + dt.school_code,
              lat: parseFloat(dt.latitude),
              lng: parseFloat(dt.longitude),
            }"
            :clickable="true"
            :draggable="false"
            @click="getPosition(dt)"
            @mouseover="getPosition(dt)"
          />
        </GmapMap>
      </div>
    </div>
    <div class="row mb-3 px-4 my-4">
      <div class="col-md-3">
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">LGA</span>
          </div>
          <select
            class="form-control custom-select"
            v-model="filters.lga"
            @change="
              getPaginatedSchools(filters);
              getAnalytics(filters);
            "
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
            v-model="filters.school_type_id"
            @change="
              getPaginatedSchools(filters);
              getAnalytics(filters);
            "
          >
            <option value="">-- choose type --</option>
            <option
              v-for="(typ, index) in school_type"
              :key="index"
              :value="typ.id"
            >
              {{ typ.type }}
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
            v-model="filters.school_category"
            @change="
              getPaginatedSchools(filters);
              getAnalytics(filters);
            "
          >
            <option value="">-- choose type --</option>
            <option value="public">Public</option>
            <option value="private">Private</option>
          </select>
        </div>
      </div>
      <div class="col-md-3">
        <div class="input-group">
          <div class="input-group-prepend">
            <span class="input-group-text">Search School</span>
          </div>
          <input
            type="text"
            v-model="filters.search"
            class="form-control"
            id=""
            @keyup="getPaginatedSchools(filters)"
            placeholder="Search by school name"
          />
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-md-12">
            <div class="table-responsive">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="
                  align-middle
                  my-3
                  table table-borderless table-striped table-hover
                  m-2
                "
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="41%">School Deatails</th>
                    <th width="17%">longitude</th>
                    <th width="17%">latitude</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, index) in schools.data" :key="index">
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
                          </div>
                          <div class="widget-content-right">
                            <div
                              class="badge badge-danger"
                              v-if="dt.school_code"
                            >
                              {{ dt.school_code }}
                            </div>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      {{ parseFloat(dt.longitude) }}
                    </td>
                    <td>
                      {{ parseFloat(dt.latitude) }}
                    </td>
                    <td>
                      <a
                        :href="
                          route('location.details', { school_id: dt.schid })
                        "
                        class="btn btn-primary btn-sm"
                        >Details</a
                      >
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <pagination
          :links="schools.links"
          v-on:fetchDataFrom="getNextPage($event)"
        ></pagination>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import { Link } from "@inertiajs/inertia-vue";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faCalendarAlt,
  faAngleDown,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faArrowLeft,
  faArrowRight,
  faCog,
  faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faAngleDown,
  faCalendarAlt,
  faStar,
  faAngleUp,
  faTh,
  faBusinessTime,
  faCog,
  faArrowLeft,
  faArrowRight,
  faDotCircle
);

export default {
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Schools Geolocation",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",
    current: {},
    form: {},
    geolocation: {},
    loading: false,
    used_by: {},
    schools: {},
    admCat: {},
    school_name: "",

    lgas: {},
    school_adm_cat: {},
    school_type: {},

    filters: {},
    localGovt: {},
    analytics: {},

    refreshMap: 0,
    center: {
      lat: 7.14777,
      lng: 3.339374,
    },
    current_tag: false,
  }),
  props: {
    school: Object,
  },
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getSchoolInfo() {},
    getPosition(d) {
      this.current_tag = d;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("location.paginated_school");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.refreshMap += 1;
        });
    },

    getAnalytics(filters) {
      this.loading = true;
      axios
        .post(this.route("location.analytics"), { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.analytics = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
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
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },
  },
  mounted() {
    this.getSchoolType();
    this.getAnalytics();
    this.fetchMoestLgas();
    this.getPaginatedSchools();
    this.$getLocation({})
      .then((coordinates) => {
        this.geolocation = coordinates;
        console.log("my current geo === ", this.geolocation);
      })
      .catch((err) => {
        // alert('No access granted')
      });
  },
  created() {},
};
</script>
