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
          class="col-sm-12 col-md-6"
          v-if="$page.props.user.user_type == 'parent'"
        >
          <inertia-link class="widget-link-tag" :href="route('ce.index')">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">COMMON ENTRANCE APPLICATION</div>
            </div>
          </inertia-link>
        </div>
        <div
          class="col-sm-12 col-md-6"
          v-if="$page.props.user.user_type == 'school_admin'"
        >
          <inertia-link class="widget-link-tag" :href="route('bece.index')">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-cloud-upload text-primary'"></i>
              </div>
              <div class="widget-numbers">B.E.C.E APPLICATION</div>
            </div>
          </inertia-link>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
  },
  data: () => ({
    heading: "Enrolement Category",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
  }),
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
</style>
