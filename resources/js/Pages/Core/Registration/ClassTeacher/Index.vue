<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Class-Teacher Allocation &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Allocate Class Teacher"
                  triggers="hover focus"
                  :content="'Kindly assign teacher to their respective classes e.g JSS1 A - Ajalekoko M then click on save all.'">
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">

              <show-class-teacher />

            </div>
          </div>
        </div>
        <div class="card-footer"></div>
      </div>
    </div>
  </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import ClassAllocation from './ClassAllocation';


library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    "show-class-teacher": ClassAllocation
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Class-Teacher Allocation",
    subheading: "Allocate Teachers to  Subjects",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,

    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
};
</script>
<style scoped>
</style>
