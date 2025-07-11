<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />

        <div class="col-md-12">
          <div class="card shadow">
            <div class="card-header">
              <i
                class="header-icon pe-7s-config icon-gradient bg-plum-plate"
              ></i>
              Transaction Response
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12 text-center">
                  <div
                    class="alert"
                    :class="{
                      'alert-success': data.transaction.status == 'approved',
                      'alert-danger': data.transaction.status == 'declined',
                      'alert-warning': data.transaction.status == 'reversed',
                    }"
                  >
                    <h4>Payment {{ data.transaction.status }}</h4>
                    <p>Redirecting you back to your request page please wait</p>
                    <!-- <pre>
                    {{ data.transaction.ststua }}
                    </pre> -->
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import Spinner from "vue-spinkit";
import { Link } from "@inertiajs/inertia-vue";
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
  props: {
    data: Object,
  },
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Link,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Transaction Response",
    subheading: "Transaction Response",
    icon: "pe-7s-lock icon-gradient bg-tempting-azure",
    loading: false,
    filters: {},
  }),

  methods: {},
  mounted() {
    console.log("response", this.data);
    if (this.data.payment_initiated_from.length > 0) {
      window.url = this.data.payment_initiated_from;
      setTimeout(function () {
        window.location = window.url;
      }, 2000);
    }
  },
};
</script>
<style>
.widget-chart {
  padding: 1em !important;
  font-size: large;
}
</style>
