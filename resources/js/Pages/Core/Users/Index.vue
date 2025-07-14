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
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                User Manager
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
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
                      @click="$bvModal.show('create-user')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New User</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control" @keyup="getPaginatedUsers(filters)"
                    />
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">User Type Filter</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.user_type"
                      @change="getPaginatedUsers(filters)"
                    >
                      <option value="">-- choose --</option>
                      <option
                        v-for="type in user_types && user_types.data"
                        :key="type.id"
                        :value="type.id"
                      >
                        {{ type.user_type_name }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="scroll-area-xl">
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="10%">User ID</th>
                      <th width="40%">Fullname</th>
                      <th width="5%">Sex</th>
                      <th width="10%">E-mail</th>
                      <th width="15%">Phone</th>
                      <th width="10%">User Type</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(user, index) in users && users.data.data" :key="index">
                      <td>{{ index + 1 }}</td>
                      <td>{{ user.user_id }}</td>
                      <td>
                        {{ user.lname }} {{ user.fname }} {{ user.mname }}
                      </td>
                      <td>{{ user.sex }}</td>
                      <td>{{ user.email }}</td>
                      <td>{{ user.phome }}</td>
                      <td>{{ user.user_type.user_type_name }}</td>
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
                                  $bvModal.show('edit-user')
                                  getCurrent(user)
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Edit User</span>
                              </button>
                            </div>
                            <div>
                              <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="has_permission('core.users.students.login_as')"
                                    @click="doLoginAs(user)"
                                >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Login in as</span>
                                </button>
                            </div>
                            <div>
                              <button
                                type="button"
                                tabindex="3"
                                class="dropdown-item"
                                @click="resetPassword(user)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Reset Password</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            <div class="card-footer">
                <pagination :links="users.data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-user"
      size="lg"
      hide-footer
      title="Create User"
    >
    <create-user :my_modal="this.$bvModal"  :userType="user_types"/>
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-user" size="md" hide-footer title="Edit Users">
      <edit-user :my_modal="this.$bvModal" :form="current" :userType="user_types"/>
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import Main from '@/Layout/Wrappers/baseLayout'
import PageTitle from '@/Layout/Components/PageTitle'
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from "@/Layout/Components/Pagination";
import CreateUser from './Partials/CreateUser';
import EditUser from './Partials/EditUser';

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
    CreateUser,
    EditUser,
    'font-awesome-icon': FontAwesomeIcon,
  },
  data() {
    return {
      heading: 'User Manager',
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',
      current_users: null,
      users: {data:{}},
      user_types: {},
      current: {},
      filters: {},
    }
  },
  methods: {
    // method to get all sessions
    getPaginatedUsers(filters = null, url = false) {
      this.loading = true
      let uri = url ? url : route('core.users.get_user')
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.users = res.data
        })
        .catch((err) => {
        })
        .finally(() => {
          this.loading = false
        })
    },
    getCurrent(data){
      this.current = data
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
     resetPassword(data) {
      this.$swal({
        icon: "warning",
        title: "Reset Password",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios 
            .put(route("core.users.reset-password"), data)
            .then((res) => {
                if(res.status == 200) {
                  toastr["success"]("Password reset successfully", "Success");
                  if (res.data.status) {
                    this.$inertia.visit("/core/users", {
                      method: "get",
                      replace: false,
                      preserveState: false,
                      preserveScroll: false,
                      only: [],
                    });
                  }
                } else {
                  this.$swal("Error", res.data.message, "error");
                }
                
            })
            .catch((err) => {
              // this.$swal("Error", "Network Issue.Pls try again ", "error");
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
      this.getPaginatedUsers(this.filter, k)
    },

    setCurrentUser(user) {
      this.current_user = user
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
  },
  computed: {},
  mounted() {
    this.getUserType()
    this.getPaginatedUsers()
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
