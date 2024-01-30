<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
        <div class="row">
          
            <div class="col-sm-12">
                <div class="mb-3 card">
                    <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                    />
                    <div class="card-header-tab card-header">
                    <div
                        class="
                        card-header-title
                        font-size-lg
                        text-capitalize
                        font-weight-normal
                        "
                    >
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                        Students
                    </div>
                    <!-- <div class="btn-actions-pane-right">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Filter by Admission </span>
                        </div>
                        <select
                            name=""
                            id=""
                            class="form-control custom-select"
                           
                            
                            
                        >
                            <option value="">--Select LGA--</option>
                        </select>
                        </div>
                    </div> -->
                    
                    </div>
                    <div class="card-body">
                    <div class="row" v-if="wards.data.length">
                        <div
                        class=" col-sm-4" v-for="(w,i) in wards.data" :key="i">
                        <div class="card-shadow-primary card-border mb-3 card">
                            <div class="dropdown-menu-header">
                            <div class="dropdown-menu-header-inner bg-dark">
                                <div class="menu-header-content">
                                <div class="avatar-icon-wrapper mb-3 avatar-icon-xl">
                                    <div class="avatar-icon">
                                        <img v-if="w.image" :src="w.image" style="max-width:100%; max-height:300px" alt="Avatar 5" />
                                        <img v-else src="https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png" style="max-width:100%; max-height:300px" alt="Avatar 5" />
                                    </div>
                                </div>
                                <div>
                                    <h5 class="menu-header-title">
                                        {{w.fname}} {{w.lname}} {{w.mname}}
                                    </h5>
                                    <h6 class="menu-header-subtitle">
                                        {{(w.userid ? w.userid : 'Empty')}}
                                    </h6>
                                    <h6 class="menu-header-subtitle">
                                        {{w.sex}}
                                    </h6>
                                </div>
                                <div
                                    class="menu-header-btn-pane pt-1"
                                    style="visibility:hidden"
                                >
                                    <div class="badge badge-success mb-2">
                                    Application Completed
                                    </div>
                                    
                                </div>
                                 <div  style="display:none">
                                    <div class="badge badge-success mb-2">
                                        Admitted
                                    </div>
                                </div>
                        
                                </div>
                            </div>
                            </div>
                            <div
                            class="text-center d-block card-footer"
                           
                            >
                            <inertia-link
                                class="btn-shadow btn-wide btn-pill btn btn-warning"
                                href="'/ce/form?id=' + app.id"
                                 style="display:none"
                            >
                                <span
                                class="badge badge-warning badge-pulse"
                                >Badge</span
                                >
                                Complete Application
                            </inertia-link>
                            </div>
                            <div
                            class="text-center d-block card-footer"
                           
                            >
                            <button
                                class="btn-shadow btn-wide btn-pill btn-block btn btn-info mt-2"
                                 v-if="has_permission('core.users.students.login_as')"
                                @click="doLoginAs(w)"
                            >
                                Login as
                                
                            </button>

                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="row" v-else>
                        <div class="col-12 alert alert-info text-center">
                        <h5>You have no student created yet</h5>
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
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import toastr from 'toastr';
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
    PageTitle,
    Pagination,
    'font-awesome-icon': FontAwesomeIcon,
    VueElementLoading,
  },
   mounted() {
    this.getPaginatedWards()
  },
  data() {
    return {
      heading: "Ward",
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',
     loading: false,
      wards:{data:[]},
    }
  },
  methods: {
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
            data: {id: rec.id},
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    getPaginatedWards(filters = null, url = false) {
      this.loading = true

      axios
        .post(this.route('core.users.parents.wards.get_paginated_wards'), { filters: filters })
        .then((res) => {
          this.wards = res.data.data;

        })
        .catch((err) => {
          toastr.error('Network error')
        })
        .finally(() => {
          this.loading = false
        })
    },
   
  },
  computed: {},
 
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
