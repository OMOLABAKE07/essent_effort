<template>
    <div class="row">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-md-12">
            <div class="card shadow">
                <div class="card-header"><i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>Roles
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                    >
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                            <font-awesome-icon icon="th" />
                        </span>
                        <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                            v-if="has_permission('core.acl.role.create')"
                                    @click="$bvModal.show('create-role')">
                                    <i class="pe-7s-airplay icon-gradient bg-grow-early mr-2"></i>
                                    <span> Add New Role </span>
                                </button>
                            </div>
                        </b-dropdown>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-sm table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="30%">Role</th>
                                <th width="50%">Description</th>
                                <th width="10%">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(role, index) in roles" :key="role.id">
                                <td>{{ index + 1 }}</td>
                                <td>
                                    {{ role.name }}
                                </td>
                                <td>{{ role.description }}</td>
                                <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                                    v-if="has_permission('core.acl.role.create') || has_permission('core.acl.role.update')"
                                       >
                                       <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                           <span slot="button-content">
                                               <font-awesome-icon icon="th" />
                                            </span>
                                            <div>
                                                <button type="button" tabindex="0" v-if="role.is_sys == 'no'"
                                                    class="dropdown-item"
                                                    @click="$bvModal.show('edit-role'); SelectedRole(role);">
                                                    <i class="pe-7s-look icon-gradient bg-primary mr-2"></i>
                                                    <span> Edit Role</span>
                                                </button>

                                                <button type="button" tabindex="1" class="dropdown-item"
                                                    @click="$bvModal.show('Attach-Perm'); SelectedRole(role);">
                                                    <i class="pe-7s-door-lock icon-gradient bg-grow-early mr-2"></i>
                                                    <span> Attach Permission </span>
                                                </button>

                                                <button type="button" tabindex="2" class="dropdown-item"
                                                    @click="$bvModal.show('View-Perm'); SelectedRole(role); ">
                                                    <i class="pe-7s-look icon-gradient bg-primary mr-2"></i>
                                                    <span> View Permissions </span>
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
        </div>

        <!-- Manage Role modal  -->
        <b-modal id="create-role" hide-footer size="md" title="Create New Role">
            <CreateRole :my_modal="this.$bvModal" @role-created="getAllRoles" />
        </b-modal>


        <b-modal id="edit-role" hide-footer size="md" title="Edit Role">
            <EditRole :my_modal="this.$bvModal" :current_role="selected_role" @role-updated="getAllRoles" />
        </b-modal>

        <!-- Attach Permission modal  -->
        <b-modal id="Attach-Perm" hide-footer size="xl" :title="'Attach permission to ' + selected_role.name">
            <AttachPermission :my_modal="this.$bvModal" :model="selected_role" />
        </b-modal>

        <!-- View Permission modal  -->
        <b-modal id="View-Perm" hide-footer size="md" :title="'Attached permission for ' + selected_role.name">
            <ViewPermission :my_modal="this.$bvModal" :model="selected_role" />
        </b-modal>

    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import CreateRole from "./Partials/Create";
import EditRole from "./Partials/Edit";
import AttachPermission from "./Partials/AttachPermission";
import ViewPermission from "./Partials/ViewPermissions"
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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueElementLoading,
        CreateRole,
        EditRole,
        ViewPermission,
        AttachPermission,
    },

    data() {
        return {
            loading: false,
            APloading: false,
            selected_role: Object,
            permissions: [],
            attachPermissions: [],
            roles: [],
        }
    },

    methods: {
        SelectedRole(data) {
            this.selected_role = data
        },

        getAllRoles() {
            this.loading = true;
            axios
                .get(this.route("core.acl.role.index"))
                .then(res => {
                    if (res.data.status) {
                        this.roles = res.data.data;
                    }
                    this.loading = false;
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                    this.loading = false;
                })
        },


        viewRolePerm(id) {
            this.APloading = true;
            axios
                .get(this.$route("app.role.permissions", id))
                .then(res => {
                    this.permissions = res.data;
                    this.APloading = false;
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                    this.APloading = false;
                })
        },
        attachRolePerm(id) {
            this.APloading = true;
            axios
                .get(this.$route("app.role.get.attach", id))
                .then(res => {
                    this.attachPermissions = res.data;
                    this.attachPermissions.forEach(perm => {
                        if (perm.roles.length > 0) {
                            Object.assign(perm, { status: true })
                        } else {
                            Object.assign(perm, { status: false })
                        }
                    });
                    this.APloading = false;
                })
                .catch(err => {
                    swal("Error", "Unable to fetch Data", "error");
                    this.APloading = false;
                })
        },


    },
    mounted() {
        this.getAllRoles()
    }


}
</script>

<style scoped></style>
