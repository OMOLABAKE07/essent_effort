<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
           Local Government Schools Mapping &nbsp; <b-badge href="#" variant="info" id="subTchManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'subTchManager'"
                  :placement="'right'"
                  title="Map Local Governments Schools"
                  triggers="hover focus"
                  :content="'Kindly assign schools to schools in different local governments e.g Ijebu-Ode Grammer School  - Abeokuta Grammer School then click on save all.'">
        </b-popover>
          <div class="alert alert-info mb-0 mt-3 mr-3 ml-3">
            <strong>Note:</strong> Please select Allocated Local Government from the  <strong>Allocated LGA</strong> drop-down below, Choose the school you want to allocate to the listed schools and click on the <b>Save All</b> button
          </div>
        <div class="card-body mt-0">
          <div class="row justify-content-center">
            <div class="col-md-12">

              <sch_mapping />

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
import sch_mapping from './sch_mapping';


library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    "sch_mapping": sch_mapping
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "LGA School Mapping",
    subheading: "Map schools to new schools for script marking",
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
