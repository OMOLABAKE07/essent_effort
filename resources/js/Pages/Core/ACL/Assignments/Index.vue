<template>
  <div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
               Attach Role/Permission to Users
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                      @keyup="getPaginatedUsers(filters)"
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
                      <th width="45%">User Details</th>
                      <th width="45%">Attached Role</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(user, index) in users && users.data.data"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img width="42" height="50" :src="user.image" alt="" class="rounded" />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">{{ user.lname + ' ' + user.fname + ' ' + user.mname }}</div>
                              <div class="widget-subheading">
                                {{user.sex }}
                              </div>
                              <div class="widget-subheading">
                                {{ user.user_type.user_type_name }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">{{ user.userid }}</div>
                            </div>
                          </div>
                          </div>
                      </td>
                      <td>
                        <div v-if="user.roles.length > 0">
                          <small v-for="role in user.roles" :key="role.id">
                            <b-badge variant="secondary">
                              {{ role.name }}
                            </b-badge>
                            &nbsp;
                          </small>
                        </div>
                        <div v-else>
                          <small>
                            <b-badge variant="danger">NO ROLES</b-badge>
                            &nbsp;
                          </small>
                        </div>
                      </td>
                      <td>
                        <div class="btn-actions-pane-right actions-icon-btn"
                        v-if="has_permission('core.acl.user.manage.permission') || has_permission('core.acl.user.manage.role')"
                        >
                        <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div
                            >
                            <button
                            v-if="has_permission('core.acl.user.manage.permission')"
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show('Attach-User-Permission')
                                  setCurrentUser(user)
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Attach Direct Permission</span>
                              </button>
                            </div>

                            <div v-if="has_permission('core.acl.user.manage.role')">
                              <button
                                type="button"
                                tabindex="3"
                                class="dropdown-item"
                                @click="
                                  setCurrentUser(user)
                                  $bvModal.show('attach-role')
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Attach Role</span>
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
              <pagination
                :links="users.data.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="Attach-User-Permission"
      size="xl"
      hide-footer
      title="Attach Direct Permission to "
    >
     <AttachUserPermission  :my_modal="this.$bvModal" :user_model="current_user"/>
    </b-modal>

    <b-modal id="attach-role" size="xl" hide-footer title="Attach Role to ">
        <AttachRole  :my_modal="this.$bvModal" :user_model="current_user" @role-attached="getPaginatedUsers"/>
    </b-modal>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { library } from '@fortawesome/fontawesome-svg-core'
import Pagination from '@/Layout/Components/Pagination'
import AttachUserPermission from './Partials/AttachPermission'
import AttachRole from './Partials/AttachRole'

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
    Pagination,
    AttachUserPermission,
    AttachRole,
    VueElementLoading,
    'font-awesome-icon': FontAwesomeIcon
  },
  data() {
    return {
      loading: false,  
      current_user: {},
      users: { data: {} },
      user_types: {},
      filters: {},
    }
  },
  methods: {
    // method to get all sessions
    getPaginatedUsers(filters = null, url = false) {
      this.loading = true
      let uri = url ? url : route('core.acl.user.index')
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.users = res.data
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        })
    },

    getUserType() {
      this.loading = true;
      axios
        .get(route('core.users.get_user_type'))
        .then((res) => {
          this.user_types = res.data
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;

        })
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getPaginatedUsers(this.filters, k)
    },

    setCurrentUser(user) {
      this.current_user = user;
    },

    doLoginAs(rec) {
      this.$swal({
        icon: 'info',
        title: 'Login As ' + rec.lname,
        text: 'Are you sure you want to perform this operation?',
        showCancelButton: true,
        confirmButtonText: 'Yes Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route('dologin'), {
            method: 'post',
            data: rec,
            onFinish: (page) => {
              location.reload()
            },
          })
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info')
        }
      })
    },
  },
  computed: {},
  mounted() {
    this.getUserType()
    this.getPaginatedUsers()
  },
}
</script>

<style></style>
