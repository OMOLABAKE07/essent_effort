<template>
  <div>
    <div class="row">
      <div class="col-sm-12">
        <div class="row" v-if="analytics">
          <VueElementLoading
            :active="analyticsLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Public</th>
                  <th>Private</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.public }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.private }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Male</th>
                  <th>Female</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.male }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.female }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
          <div class="col">
            <div class="card my-3 text-left">
              <table class="table table-borderless">
                <tr class="text-center">
                  <th>Placed</th>
                  <th>Unplaced</th>
                  <th>Total</th>
                </tr>
                <tr class="text-center">
                  <th>
                    <b class="h4">{{ analytics.placed }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.unplaced }}</b>
                  </th>
                  <th>
                    <b class="h4">{{ analytics.total }}</b>
                  </th>
                </tr>
              </table>
            </div>
          </div>
        </div>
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
              <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
              Placement Registration for students
              <span
                class="position-absolute"
                style="right: 1%"
                v-if="has_permission('placement.admin')"
              >
                <button class="btn btn-primary" @click="print">
                  <i class="fa fa-print"></i> Print
                </button>
              </span>
            </div>
          </div>
          <div >
            <div class="col-md-12">
              <Place
                :session="session"
                :admission_session_record="admission_session_record"
                v-if="$page.props.auth.school.school_type_id == 1"
              />
              <PlaceInto
                :session="session"
                :admission_session_record="admission_session_record"
                v-else
              />
              <!-- <div class="alert alert-info text-center"  >
                            <h4>This page is currently not active for placing student yet. Check back later </h4>
                          </div> -->
            </div>
          </div>
          <!--<div v-else class="card">-->
          <!--  <div class="card-body">-->
          <!--    <div class="alert alert-info">-->
          <!--      <h4>Admission for Placement is not open</h4>-->
          <!--    </div>-->
          <!--  </div>-->
          <!--</div>-->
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
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Place from "./place/index";
import PlaceInto from "./PlacedInto/index";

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
import Tabs from "vue-tabs-with-active-line";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Place Student.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  UnPlace Student.',
    value: "tab2",
    disabled: false,
  },
];
export default {
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Tabs,
    Place,
    PlaceInto,
  },
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      heading: "Placement",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      all_students: { data: [] },
      current: {},
      filters: {},
      currentTab: "tab1",
      tabs: TABS,
      lgas: {},
      analyticsLoading: true,
      loading: false,
      session_term: [],
      currentLink: "",
      lgas: [],
      session: [],
      analytics: false,
      apply_status: false,
      admission_session_record: {},
    };
  },
  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
    },
    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.sessions"))
        .then((res) => {
          this.session = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    print() {
      eventBus.$emit("printStdInfo");
    },
  },
  created() {
    eventBus.$on("placement_analytics_data", (data) => {
      this.analyticsLoading = false;
      this.analytics = data;
    });
  },
  mounted() {
    axios
      .get(this.route("api.get_active_placement_admission"))
      .then((res) => {
        this.admission_session_record = res.data;

        if (res.data == null) return (this.apply_status = false);
        if (res.data.status == "active" && res.data.apply_status == "active")
          return (this.apply_status = true);
      })
      .catch((err) => {
        this.$swal("Error", "Error", "error");
      })
      .finally(() => {
        this.loading = false;
      });
    this.fetchMoestLgas();
    this.getAllSession();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
