<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="pt-4">
      <div>
        <tabs
          :tabs="tabs"
          :currentTab="currentTab"
          :wrapper-class="'body-tabs shadow-tabs'"
          :tab-class="'tab-item'"
          :tab-active-class="'tab-item-active'"
          :line-class="'tab-item-line'"
          @onClick="handleClick"
        />
      </div>
      <div class="card">
        <div class="card-body">
          <div class="col-md-12" v-if="currentTab === 'tab1'">
            <SchoolTransfer />
          </div>
          <div class="col-md-12" v-if="currentTab === 'tab2'">
            <Relocation />
          </div>
          <div class="col-md-12" v-if="currentTab === 'tab3'">
            <SpecialPlacement />
          </div>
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
import SchoolTransfer from "./Partials/SchoolTransfer/Index";
import Relocation from "./Partials/Relocation/Index";
import SpecialPlacement from "./Partials/SpecialPlacement/Index";
import vSelect from "vue-select";
import Tabs from "vue-tabs-with-active-line";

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
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  School Transfer.',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i>  Relocation.',
    value: "tab2",
    disabled: false,
  },
  {
    title:
      '<i class="badge badge-pill badge-primary">3</i>  Special Placement.',
    value: "tab3",
    disabled: false,
  },
];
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
    Tabs,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    "v-select": vSelect,
    SchoolTransfer,
    Relocation,
    SpecialPlacement,
  },
  data() {
    return {
      currentTab: "tab1",
      tabs: TABS,
      heading: "Admin Transfer",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_min_staff: null,
      school_transfer: { data: {} },
      user_types: {},
      current: {},
      filters: {},
      sts: false,
      lgas: [],
      loading: false,
      analytics: {
        total: 0,
        total_male: 0,
        total_female: 0,
        declined: 0,
        approved: 0,
        pending: 0,
        outside_ogun_state: 0,
        outside_ogun_state_male: 0,
        outside_ogun_state_female: 0,
        within_ogun_state: 0,
        within_ogun_state_male: 0,
        within_ogun_state_female: 0,
      },
      school_type: {},
      localGovt: {},
      session: [],
      currentLink: "",
      load_analytics: false,
      schools: [],
      admin_status: true,
      showLga: false,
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
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },
    getSchool(filters = null) {
      if (filters != null) filters.school_type = filters.school_type_id;

      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get all sessions
    getPaginatedSchoolTRansfer(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route("admission.transfer_placement.admin_report.all");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.school_transfer = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getPaginatedSchoolTRansferAllApplicant(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route("admission.transfer_placement.admin_report.all");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.school_transfer = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getCurrent(data) {
      this.current = data;
    },
    changeStatus(id, status) {
      this.$swal({
        icon: "warning",
        title: `Change status to ${status}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, (this action is irreversable!)",

        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .put(
              this.route(
                "admission.transfer_placement.admin_report.change_status"
              ),
              {
                id,
                status,
              }
            )
            .then((res) => {
              toastr.success("Status updated successfully");
              this.getPaginatedSchoolTRansfer(this.filters);
              this.getPaginatedSchoolTRansferAllApplicant(this.filters);
            })
            .catch((err) => {
              if (err.response.status == 400) {
                return this.$swal(
                  "Error",
                  "Network Issue.Pls try again ",
                  "error"
                );
              }
              this.$swal(
                "Error",
                "Something went wrong, please try again later ",
                "error"
              );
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

    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
      this.getPaginatedSchoolTRansfer(this.filter, k);
      this.getPaginatedSchoolTRansferAllApplicant(this.filter, k);
    },
    setCurrentUser(user) {
      this.current_min_staff = user;
    },
    getSchoolTfiltersype() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getAnalytics(filters = null) {
      this.load_analytics = true;
      axios
        .post(
          this.route("admission.transfer_placement.admin_report.analytics"),
          { filters: this.filters }
        )
        .then((res) => {
          this.analytics = res.data[0];
          this.load_analytics = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.load_analytics = false;
        });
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
    showSchoolInfo(data) {
      this.getPaginatedSchoolTRansfer(this.filters);
      this.getPaginatedSchoolTRansferAllApplicant(this.filters);
      this.getAnalytics(this.filters);
    },
  },
  computed: {},
  mounted() {
    this.admin_status = 1 == this.$page.props.auth.user.user_type_id;
    if (!this.admin_status)
      this.filters.school_id = this.$page.props.auth.school;

    this.filters.ses_id = this.$page.props.active_session.session_id;
    this.showLga =
      "administrative" == this.$page.props.auth.user.ministry_staff &&
      this.$page.props.auth.user.ministry_staff.staff_type;
    // this.getSchool(this.filters);
    // this.getAllSession()
    // this.getSchoolTfiltersype()
    // this.getPaginatedSchoolTRansfer()
    // this.fetchMoestLgas();
    // this.getAnalytics();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

