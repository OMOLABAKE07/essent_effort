<template>
    <div class="main-card card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="createTransfer" enctype="multipart/form-data">
            <div class="card-body">
                <!-- created on jun 20/2024 -->
                <div class="row">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <div class="card">
                            <div class="card-body pt-0">
                                <div class="text-center">
                                    <img src="https://ogsera.ogunstate.gov.ng/storage/avatars/students/0000062a-d093-4d6e-b1a3-8b766715729664b0d01dada3c.png"
                                        alt="individual image" style="width:50px;height:50px; border-radius: 100%;">
                                </div>
                                <div style="line-height: 1.6;">
                                    <p class="card-title text-center mb-0"><b>Oluwatobi Mojolaoluwa</b> <span
                                            class="light-text">GSGO21</span>
                                    </p>
                                    <p class="text-center mb-0" style="word-spacing: 5px;"> May/1992 Female</p>
                                </div>
                                <hr>
                                <div class="py-1">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">Current School:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">Honeywell Land
                                            Nursery and Primary
                                        </span>
                                    </div>

                                </div>

                                <div class="py-1">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">Teaching Subject:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">Mathematics</span>
                                    </div>

                                </div>

                                <div class="py-1">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">Class:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">JSS 2</span>
                                    </div>

                                </div>

                                <div class="py-2">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">Active years:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">10years</span>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="card round">
                            <div class="card-body">
                                <h5 class="card-title"><b>Academic Qualification</b></h5>
                                <!-- <p class="card-text">With supporting text below as a natural lead-in to additional content.</p>
                  <a href="#" class="btn btn-primary">Go somewhere</a> -->
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <td style="font-size: 10px; font-weight: bolder;">Qualification</td>
                                            <td style="font-size: 10px; font-weight: bolder;">Bachelor of Science</td>
                                        </tr>

                                        <tr>
                                            <td style="font-size: 10px; font-weight: bolder;">Institution</td>
                                            <td style="font-size: 10px; font-weight: bolder;">Obafemi Awolowo University
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="font-size: 10px; font-weight: bolder;">Subject Expertise</td>
                                            <td style="font-size: 10px; font-weight: bolder;">Economics</td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-3 mb-3">
                    <div class="col-sm-6 ">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Transfer History</h5>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="scroll-area-lg" style="overflow-x: scroll;">
                                            <div class="table-responsive-sm">
                                                <table class="table table-sm table-striped table-bordered table-hover">
                                                    <thead>
                                                        <tr>
                                                            <td width="3%">#</td>
                                                            <!-- <th width="6%">User ID</th> -->
                                                            <td width="30%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Teacher Details</small>
                                                                
                                                            </td>
                                                            <td width="30%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Transfer from</small>

                                                            </td>
                                                            <td width="30%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Transfer to</small>
                                                            </td>
                                                            <td width="2%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Status</small>

                                                            </td>
                                                            <td width="10%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Session</small>

                                                            </td>
                                                            <td width="5%">
                                                                <small class="text-sm font-weight-bold" style="white-space: nowrap;">Action</small>

                                                            </td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr v-for="(gd, index) in 3" :key="index">
                                                            <td>{{ index + 1 }}</td>

                                                            <td width="30%">
                                                                <small class="text-sm text-dark" style="white-space: nowrap;">nwafor chukwudi</small>
                                                            </td>
                                                            <td>
                                                                <small class="text-sm" style="white-space: nowrap;">Dominion Private School</small> 
                                                            </td>
                                                            <td>
                                                                <small class="text-sm" style="white-space: nowrap;">Fatom Private School</small>                                                               
                                                            </td>
                                                            <td>
                                                                <small class="mb-2 mr-2 text-sm badge badge-pill badge-success" style="white-space: nowrap;">
                                                                    Approved</small>
                                                            </td>
                                                            <td>
                                                                <small class="text-sm" style="white-space: nowrap;">2023/2024</small>                                                               

                                                                
                                                            </td>

                                                            <td>
                                                                <div class="btn-actions-pane-right actions-icon-btn">
                                                                    <b-dropdown toggle-class="btn-icon btn-icon-only"
                                                                        variant="link" right>
                                                                        <span slot="button-content">
                                                                            <font-awesome-icon icon="th" />
                                                                        </span>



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
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">School Transferred </h5>

                                <div class="py-3">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">School:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">Honey Land Private
                                            School
                                        </span>
                                    </div>
                                </div>
                                <div class="py-3">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">LGA:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">Odeda</span>
                                    </div>
                                </div>
                                <div class="py-3">
                                    <div class="" style="font-size: 10px; font-weight: bolder;">Available (Mathematic)
                                        teacher:
                                        <span class="" style="font-size: 10px; font-weight: bolder;">3</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-1 d-md-flex justify-content-md-end pt-5">
                            <button type="button" class="btn btn-outline-primary text-danger mr-3 " disabled>Decline</button> 
                            <button class="btn btn-primary" type="button">Approve</button>
                        </div>

                    </div>
                </div>

            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 text-danger btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" v-if="confirm">Initiate Transfer</button>
            </div>
        </form>
    </div>
</template>
<script>
import VueMask from 'v-mask';
import toastr from "toastr";
import ImageUpload from '@/Layout/Components/ImageUpload';
import vSelect from 'vue-select'
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import {
    faCalendarAlt,
    faAngleDown,
    faStar,
    faAngleUp,
    faTh,
    faBusinessTime,
    faArrowLeft,
    faArrowRight,
    faCog,
    faDotCircle,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
    faAngleDown,
    faCalendarAlt,
    faStar,
    faAngleUp,
    faTh,
    faBusinessTime,
    faCog,
    faArrowLeft,
    faArrowRight,
    faDotCircle
);
export default {
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        VueMask,
        ImageUpload,
        VueElementLoading,
        'v-select': vSelect,
    },
    props: ['my_modal', 'data', 'staff_no'],
    data() {
        return {
            form: {},
            selected: {},
            teacher_data: {},
            sch_n: '',
            loading: false,
            details: false,
            confirm: false,
            getClassesLoading: false,
            getLgaLoading: false,
            searchLoading: false,
            filters: {},
            localGovt: {},
            school_adm_cat: {},
            school_type: {},
            schools: [],
            error_mssg: "",
            school_programmes: [],
            warning_show: false,
            lgas: [],
            class_school: [],
            transfer_list: {},
            school_select: {
                school_id: {},
            },
        }
    },

    methods: {




    },
    mounted() {

    },
}
</script>
<style scoped>
.v-select {
    background-color: white !important;
}

tr,
td {
    padding: 19px;
}
</style>