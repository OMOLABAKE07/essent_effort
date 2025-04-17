<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <transition name="fade" mode="out-in">
            <div class="row">
                <div class="col-sm-12">
                    <div class="mb-3 card">
                        <div class="card-header-tab card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                                Ogun Teach Batch
                            </div>
                            <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                        <font-awesome-icon icon="th" />
                                    </span>
                                    <div>
                                        <button type="button" tabindex="0" class="dropdown-item"
                                            @click="$bvModal.show('create-card')">
                                            <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                                            <span>Create Batch</span>
                                        </button>
                                    </div>
                                </b-dropdown>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="scroll-area-lg">
                                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                                <table class="table table-sm table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="20%">Name</th>
                                            <th width="20%">Status</th>
                                            <th width="20%">Is Current</th>
                                            <th width="5%">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr v-for="(bat, index) in batch" :key="bat.id">
                                            <td>{{ index + 1 }}</td>
                                            <td>{{ bat.name }}</td>
                                            <td>
                                                <div class="mb-2 mr-2 badge badge-pill badge-success" :class="{
                                                    'badge-success': bat.status === 'active',
                                                    'badge-danger': bat.status === 'inactive'
                                                }">
                                                    {{ bat.status }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="mb-2 mr-2 badge badge-pill badge-success" :class="{
                                                    'badge-success': bat.is_current === 'yes',
                                                    'badge-danger': bat.is_current === 'no'
                                                }">
                                                    {{ bat.is_current }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"
                                                        right>
                                                        <span slot="button-content">
                                                            <font-awesome-icon icon="th" />
                                                        </span>
                                                        <div>
                                                            <button type="button" tabindex="0" class="dropdown-item"
                                                                @click="openEditModal(bat)">
                                                                <i
                                                                    class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                                <span>Edit Admission</span>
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
                </div>
            </div>
        </transition>

        <!-- Create Modal -->
        <b-modal id="create-card" size="md" hide-footer title="Create Admission">
            <create :my_modal="this.$bvModal" @batch-created="handleBatchCreated" />
        </b-modal>

        <!-- Edit Modal -->
        <b-modal id="edit-card" size="md" hide-footer title="Edit Admission">
            <edit :my_modal="this.$bvModal" :batchData="selectedBatch" @batch-updated="handleBatchUpdated" />
        </b-modal>
    </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import create from "./Create";
import edit from "./Edit";
import VueElementLoading from "vue-element-loading";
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
import toastr from "toastr";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt, faQrcode);

export default {
    components: {
        PageTitle,
        create,
        edit,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data() {
        return {
            heading: "Ogun Teach Setup",
            subheading: ".",
            loading: false,
            icon: "pe-7s-plane icon-gradient bg-tempting-azure",
            batch: "",
            selectedBatch: null, // This holds the batch data to be edited
        };
    },
    methods: {
        getBatch() {
            this.loading = true;
            let uri = route("ogun_teach.admin.setup.get-setup");
            axios
                .post(uri)
                .then((res) => {
                    this.batch = res.data;
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                });
        },
        // Update the batch list after editing
        handleBatchUpdated(updatedBatch) {
            // Find the batch by ID and update it in the batch list
            const index = this.batch.findIndex((b) => b.id === updatedBatch.id);
            if (index !== -1) {
                this.batch.splice(index, 1, updatedBatch);
            }
        },
        handleBatchCreated(newBatch) {
            // Add the new batch to the list
            this.batch.push(newBatch);
        },
        openEditModal(batch) {
            this.selectedBatch = batch; // Set the selected batch data
            this.$bvModal.show("edit-card"); // Show the edit modal
        },
    },
    mounted() {
        this.getBatch();
    },
    layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
