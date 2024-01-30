<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
    </transition>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <!-- <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
               Manage  Phet Subjects And Topics
              </div>
            </div> -->
            <div class="card-body">
               <div class="card-body">
                    <div class="row">
                    <div class="col-md-6 mb-2">
                        <Subjects />
                    </div>
                    <div class="col-md-6 mb-2">
                        <Topics />
                    </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
  
   
  </div>
</template>

<script>
import toastr from "toastr";
import Pagination from "@/Layout/Components/Pagination";
import PageTitle from '@/Layout/Components/PageTitle'

import Main from '@/Layout/Wrappers/baseLayout'
import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";
import Subjects from "./Subjects/Index.vue";
import Topics from "./Topics/Index.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)


export default {
  components: {
    Pagination,VueElementLoading,
    'font-awesome-icon': FontAwesomeIcon,Subjects,Topics,PageTitle,
  },
  computed: {},
  mounted() {
      
  },
  data() {
    return {
      heading:"Phet Subject And Topics Bank",
      icon: 'pe-7s-piggy icon-gradient bg-tempting-azure',
      subheading:"",
     
    };
  },
  methods: {
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
