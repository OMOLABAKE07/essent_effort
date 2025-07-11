<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i
                  class="header-icon lnr-apartment mr-3 text-muted opacity-6"
                ></i>
                View School Location
              </div>
              <div class="btn-actions-pane-right actions-icon-btn">
                <span class="font-weight-bold text-info mr-3">{{
                  school_name
                }}</span>
                <span class="font-weight-bold"
                  >Lat: {{ school.lat }} - lng: {{ school.lng }}</span
                >
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive-sm">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <GmapMap
                  :center="{ lat: school.lat, lng: school.lng }"
                  :zoom="10"
                  map-type-id="terrain"
                  style="width: 100%; height: 500px"
                >
                  <GmapMarker
                    :key="index"
                    :position="school"
                    :clickable="true"
                    :draggable="true"
                    @click="getPosition(school)"
                    @mouseover="getPosition(school)"
                  />
                </GmapMap>
              </div>
            </div>
            <div class="card-footer table-responsive"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import CreateSchool from "./Partials/CreateSchool";
import EditSchool from "./Partials/EditSchool";
import UploadSchool from "./Partials/UploadSchool";
import UploadSchooLogo from "./Partials/UploadLogo";
import Pagination from "@/Layout/Components/Pagination";
import SchoolAdminUser from "./Admin/Index";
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
    CreateSchool,
    EditSchool,
    SchoolAdminUser,
    UploadSchool,
    UploadSchooLogo,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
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
  }),
  props: {
    school: Object,
    schools: Array,
  },
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getSchoolInfo() {},
    getPosition(d) {
      this.school_name = d.label;
    },
  },
  mounted() {},
  created() {
    this.$getLocation({})
      .then((coordinates) => {
        this.geolocation = coordinates;
      })
      .catch((err) => {
        // alert('No access granted')
      });
  },
};
</script>
<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
</style>
