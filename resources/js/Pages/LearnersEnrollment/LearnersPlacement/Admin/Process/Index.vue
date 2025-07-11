<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div
          class="col-md-12 mb-3"
          v-if="
            $page.props.auth.user.teacher &&
            this.$page.props.auth.user.teacher.school.school_type_id == 1
          "
        >
          <Outgoing />
        </div>

        <div
          class="col-md-12 mb-3"
          v-if="
            $page.props.auth.user.teacher &&
            this.$page.props.auth.user.teacher.school.school_type_id > 1
          "
        >
          <Incoming />
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import Incoming from "./Inward/Index";
import Outgoing from "./Outward/Index";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  layout: (h, page) => h(Main, [page]),
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Incoming,
    Outgoing,
  },

  data: () => ({
    heading: "Learners Placement processing page",
    subheading: "Place Learner to school and class ",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
  }),

  methods: {},
  mounted() {
    // console.log(this.$page.props.auth.user.teacher);
  },
};
</script>
