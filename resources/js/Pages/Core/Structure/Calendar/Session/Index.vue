<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Session
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
                v-if="has_permission('core.structure.calendar.create')"
              >
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('create-session')"
                    >
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                      <span>Add New Session</span>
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
                    <input type="text" v-model="search" class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="65%">Session Name</th>
                      <th width="15%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(sess, index) in filteredSessions" :key="sess.id">
                      <td>{{ index + 1 }}</td>
                      <td>{{ sess.session_name }}</td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{
                            'badge-success': sess.status == 'active',
                            'badge-danger': sess.status == 'inactive',
                          }"
                        >
                          {{ sess.status }}
                        </div>
                      </td>
                      <td>
                        <div
                          class="btn-actions-pane-right text-capitalize actions-icon-btn"
                          v-if="has_permission('core.structure.calendar.update')"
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
                                @click="
                                  setCurrentSession(sess);
                                  $bvModal.show('edit-session');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"
                                ></i>
                                <span>Edit Session</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.is_current == 'no'"
                                @click="changeSessiontoCurrent(sess)"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Set to Current</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.status == 'inactive'"
                                @click="changeSessionStatus(sess, 'active')"
                              >
                                <i
                                  class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Activate Session</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="sess.status == 'active'"
                                @click="changeSessionStatus(sess, 'inactive')"
                              >
                                <i
                                  class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"
                                ></i>
                                <span>Deactivate Session</span>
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
                :links="sessions.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-session" size="md" hide-footer title="Create Session">
      <create :my_modal="this.$bvModal" @session-created="getAllSessions" />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-session" size="lg" hide-footer title="Edit Session">
      <edit
        :my_modal="this.$bvModal"
        :current_sess="current_session"
        @session-updated="getAllSessions"
      />
    </b-modal>
    <!-- END create Application modal -->
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import create from "./partials/Create";
import edit from "./partials/Edit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt, faQrcode);

export default {
  components: {
    create,
    edit,
    "font-awesome-icon": FontAwesomeIcon,
    Pagination,
  },
  data() {
    return {
      heading: "Sessions",
      subheading: ".",
      icon: "pe-7s-date icon-gradient bg-tempting-azure",
      current_session: null,
      sessions: { data: [] },
      search: "",
    };
  },
  methods: {
    // method to get all sessions
    getAllSessions(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("core.structure.calendar.session.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.sessions = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllSessions(this.filter, k);
    },
    setCurrentSession(sess) {
      this.current_session = sess;
    },
  },
  computed: {
    filteredSessions: function () {
      return this.sessions.data.filter((session) => {
        return session.session_name.match(this.search);
      });
    },
  },
  mounted() {
    this.getAllSessions();
  },
};
</script>

<style></style>
