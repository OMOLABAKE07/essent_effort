<template>
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
        <!-- <div class="row">
          <div class="col-md-4"></div>
          <div class="col-md-3">
            <div class="card mb-3 widget-chart widget-chart2 text-left">
              <div class="widget-chart-content">
                <div class="widget-chart-flex">
                  <div class="widget-title text-center">
                    <span class="text-primary">Total</span>
                    <span class="widget-numbers text-dark"></span>
                  </div>
                  <div
                    class="widget-subtitle opacity-7 pl-3"
                    style="border-left: 1px solid black"
                  >
                    <span>Male -<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px" >{{agents_analytics[0].male}}</span></span
                    ><br />
                    <span>Female -<span class="ml-3 text-right text-danger" style="font-weight: 500; font-size: 12px" >{{agents_analytics[0].female}}</span></span
                    >
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4"></div>
        </div> -->
        
      <transition name="fade" mode="out-in">
        <div class="row">
        <!-- <div class="col-md-2"></div> -->
          <div class="col-md-12">
            <div class="mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                 Position
                </div>
                <div
                  class="btn-actions-pane-right text-capitalize actions-icon-btn"
                >
                <button  type="button"
                  tabindex="0"
                  class="btn btn-primary"
                  @click="$bvModal.show('create-position')">
                  <span>Add New Position</span>
                
                </button>
                </div>
              </div>
              <div class="card-body">
                
                 
                <div class="">
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                  <div class="table-responsive-sm" v-if="positions.length">
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <!-- <th width="6%">User ID</th> -->
                          <th width="40%">Position Name</th>
                          <th width="40%">Status</th>
                          <th width="5%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(gd, index) in positions" :key="index">
                          <td>{{ index + 1 }}</td>
                        <td>{{gd.position_name }}</td>
                        <td>
                            <div
                            class="mb-2 mr-2 badge badge-pill badge-success"
                            :class="{
                              'badge-success': gd.status == 'active',
                              'badge-danger': gd.status == 'inactive',
                            }"
                          >
                          {{ gd.status }}
                        </div>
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
                                                                
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('edit-position');
                                      getCurrent(gd)
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Edit Position</span>
                                  </button>
                                </div>
                                 
                                <div>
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
              <!-- <div class="card-footer">
                  <pagination :links="guardians.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
              </div> -->
            </div>
          </div>
          <!-- <div class="col-md-2"></div> -->

        </div>
      </transition>
      <!-- create Application modal -->
      <b-modal
        id="create-position"
        size="md"
        hide-footer
        title="Create Position"
      >
      <CreatePosition :my_modal="this.$bvModal"  @success="getAllocations"  />
      </b-modal>
      <!-- END create Application modal -->
      <!-- create Application modal -->
      <b-modal id="edit-position" size="md" hide-footer title="Edit Position">
        <EditPosition :my_modal="this.$bvModal"  @success="getAllocations" :position="current_position" />
      </b-modal>
      <!-- END create Application modal -->
  
    </div>
  </template>
  
  <script>
  import Main from '@/Layout/Wrappers/baseLayout'
  import PageTitle from '@/Layout/Components/PageTitle'
  import { library } from '@fortawesome/fontawesome-svg-core'
  import Pagination from "@/Layout/Components/Pagination";
  import VueElementLoading from "vue-element-loading";
  import CreatePosition from './Partials/CreatePosition';
  import EditPosition from './Partials/EditPosition';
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
      CreatePosition,
      EditPosition
    },
    data() {
      return {
        heading: 'Agents Manager',
        subheading: 'Manage Agents',
        icon: 'pe-7s-user icon-gradient bg-tempting-azure',
        current_users: null,
        positions: {data:[]},
        user_types: {},
        filters: {},
        guardian_data: {},
        loading: false,
        sts: false,
        sch_n: '',
        counts: {},
        agents_analytics: {},
        lgas: [],
        school_type:[],
        current_position: "",
      }
    },
    methods: {

       getCurrent(data){
        this.current_position = data
      },
      // method to get all teachers
      getAllocations(filters = null, url = false) {
        this.loading = true
        let uri = this.route('core.users.position.get_position')
        axios
          .get(uri, { filters: filters })
          .then((res) => {
            this.positions = res.data.data;
            console.log(this.positions, 222);
            // this.getAnalytics();
  
          })
          .catch((err) => {
          })
          .finally(() => {
            this.loading = false
          })
      },
     
      getUserType() {
        this.loading = true
        axios
          .get(route('core.users.get_user_type'))
          .then((res) => {
            this.user_types = res.data
          })
          .catch((err) => {
          })
          .finally(() => {
            this.loading = false
          })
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
              data: {id: rec.id},
              onFinish: (page) => {
                location.href="/dashboard";
              },
               
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
          }
        });
      },
      getAnalytics(filters = null) {
        axios
          .post(this.route('core.users.agents.analytics'), { filters: filters })
          .then((res) => {
            this.agents_analytics = res.data.data;
          })
          .catch((err) => {
          })
          .finally(() => {
            this.loading = false;
            this.analytics_loading =false;
          });
      },
      profileLink(id) {
        let profile_link = this.route('profile', {user_id: id})
        return profile_link
      },
  
      // setCurrUser(user){
      //     this.loading = true;
      //     this.$inertia.visit('/profile/'+user.id);
      // },
      fetchMoestLgas() {
        let url = this.route('api.get_moest_lga');
        axios.get(url)
        .then(res => {
          this.lgas = res.data;
        })
      },
      getSchoolType() {
         var url = this.route('core.structure.school.type');
        axios
          .get(url)
          .then((res) => {
            this.school_type = res.data.data;
          })
          .catch((err) => {});
      },
    },
    computed: {},
    mounted() {
    //   this.getUserType();
      this.getAllocations();
    //   this.getSchoolType();
    //   this.fetchMoestLgas();
    },
    layout: (h, page) => h(Main, [page]),
  }
  </script>
  
  <style></style>
  