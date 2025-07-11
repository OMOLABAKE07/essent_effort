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
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
              <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>

               Attendance Settings
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
          
              </div>
              <button class="btn btn-success" @click="$bvModal.show('total-school-open')" >No. of days school opened</button>
            </div>
            <div class="card-body">
    
              <div class="">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                <div class="table-responsive-sm" v-if="at_settings.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <!-- <th width="6%">User ID</th> -->
                        <th width="10%">Name</th>
                        <th width="5%">Value</th>
                        <th width="40%">Description</th>
                        <th width="5%">Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(ats, i) in at_settings.data" :key="i">
                            <td>{{i + 1}}</td>
                            <td>{{ats.name}}</td>
                            <td>{{ats.value}}</td>
                            <td>{{ats.description}}</td>
                            <td>
                                <span class="badge" :class="{'badge-success': ats.status == 'active', 'badge-danger': ats.status == 'inactive'}">
                                    {{ats.status}}
                                </span>
                            </td>
                              <td>
                          <div class="btn-actions-pane-right actions-icon-btn">
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              
                              <div v-if="ats.status == 'inactive'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="activate(ats)
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Activate</span>
                                </button>
                              </div> 
                               <div v-else>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="deactivate(ats)
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Deactivate</span>
                                </button>
                              </div> 
                             
                              <div>
                              </div>
                            </b-dropdown>
                          </div>
                         
                        </td>
                        </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
                <pagination :links="at_settings.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- Enter Number of days  modal -->
    <b-modal id="total-school-open" hide-footer :title="'Number of days school open'">
      <daysSchoolOpen :my_modal="$bvModal" />
    </b-modal>

  </div>
</template>

<script>
  import toastr from "toastr";
  import Main from '@/Layout/Wrappers/baseLayout'
  import PageTitle from '@/Layout/Components/PageTitle'
  import { library } from '@fortawesome/fontawesome-svg-core'
  import Pagination from "@/Layout/Components/Pagination";
  import VueElementLoading from "vue-element-loading";
  import daysSchoolOpen from "./Partials/total-school-open";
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
      daysSchoolOpen,
    },
    data() {
      return {
        heading: 'Attendance Settings',
        subheading: '.',
        icon: 'pe-7s-user icon-gradient bg-tempting-azure',
        at_settings: {data:{}},
        filters:{},
        loading:false
      }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("total-school-open");
        },
        getPaginatedAtSettings(fil = null, url = false) {
        this.loading = true
        axios
          .post(this.route('core.structure.attendance.getPaginatedAtSettings'), { filters: fil })
          .then((res) => {
              this.at_settings = res.data
          })
          .catch((err) => {
          
          })
          .finally(() => {
            this.loading = false
          })
      },
      getNextPage(k){
        this.getPaginatedAtSettings(this.filters, k)
      },
      activate(data) {
          this.$swal({
              icon: "warning",
              title: "Activate attendance settings",
              text: "Are you sure you want to perform this operation?",
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
          }).then((result) => {
              if (result.value) {
              axios.post(this.route("core.structure.attendance.toggle_status",{id : data.id}),{status:"activate"})
                  .then(() => {
                  toastr["success"]("Operation Successful","Success");
                  this.getPaginatedAtSettings()
                  })
                  .catch((error) => {
                  toastr["error"]("Unable to activate");

                  this.loading = false;
                  });
              } else {
                  this.$swal("Cancelled", "Operation Cancelled", "info");
                  this.loading = false;
              }
          });
      },
      deactivate(data) {
          this.$swal({
              icon: "warning",
              title: "Deactivate attendance settings",
              text: "Are you sure you want to perform this operation?",
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
          }).then((result) => {
              if (result.value) {
              axios.post(this.route("core.structure.attendance.toggle_status",{id : data.id}),{status:"inactivate"})
                  .then(() => {
                  toastr["success"]("Operation Successful","Success");
                  this.getPaginatedAtSettings()
                  })
                  .catch((error) => {
                  toastr["error"]("Unable to deactivate");
                      
                  this.loading = false;
                  });
              } else {
                  this.$swal("Cancelled", "Operation Cancelled", "info");
                  this.loading = false;
              }
          });
      }
  
    },
    computed: {},
    mounted() {
        this.getPaginatedAtSettings();
    },
    layout: (h, page) => h(Main, [page]),
  }
</script>

<style></style>
