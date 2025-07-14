<template>
    <transition name="fade" mode="out-in">
        <div>
            <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3 card">
                        <div class="card-header-tab card-header">
                            <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                                <i class="header-icon lnr-apartment mr-3 text-muted opacity-6"></i>
                                Bece Result Analysis

                                <span class="position-absolute" style="right: 1%"
                                    v-if="$page.props.auth.user.user_type_id == 1">
                                    <button class="btn btn-info ml-2" @click="downloadCSV()">
                                        Download CSV
                                    </button>
                                    <button class="btn btn-primary" @click="print()">
                                        <i class="fa fa-print"></i> Print
                                    </button>
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 mb-2">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">Admissions</span>
                                        </div>
                                        <select class="form-control custom" v-model="filters.admission_id" @change="getAnalysis()">
                                            <option value="">--select admission--</option>
                                            <option v-for="adm in admissions" :value="adm.id" :key="adm.id">
                                                {{ adm.admission_name }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale"
                                    color="var(--primary)" />
                                <vue-easy-print tableShow ref="easyPrint">
                                    <div class="table-responsive" v-if="results.length > 0">
                                        <table class="table table-bordered table-striped table-hover m-2">
                                            <thead>
                                                <tr>
                                                    <th class="sn">#</th>
                                                    <th class="subj_name">Subject Name</th>
                                                    <th class="print">Total Candidate</th>
                                                    <th class="print text-center" v-for="(k, i) in keys" :key="i">
                                                        {{ k }}
                                                    </th>
                                                    <!-- <th width="10%" class="text-center">Total Placed</th> -->
                                                    <!-- <th width="10%" class="text-center">Remaining Quota</th> -->
                                                    <!-- <th width="5%">Action</th> -->
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="(result, i) in results" :key="i">
                                                    <td>{{ i + 1 }}</td>
                                                    <td>{{ result.subject_name }}</td>
                                                    <td>{{ result.tot_cadidate }}</td>
                                                    <td v-for="(k, m) in keys" :key="m">
                                                        {{ result[k] }}
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="alert alert-danger" v-else>
                                        No record found use the filter to query the needed data.
                                    </div>
                                </vue-easy-print>
                            </div>
                        </div>

                        <div class="card-footer">
                            <!-- <pagination :links="schools_data.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-body">
                            <BarChat v-if="!loading" :chartdata="chartdata" :options="chatoptions" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import BarChat from '../../../../../Charts/chart';
import PageTitle from '@/Layout/Components/PageTitle'
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Trend from "vuetrend";
import vueEasyPrint from "vue-easy-print";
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
    props: {

    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
        vueEasyPrint,
        BarChat
    },
    layout: (h, page) => h(Main, [page]),
    data: () => ({
        heading: "Result Analysis",
        subheading: "Result Grade Setup Management",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        filters: {},
        loading: false,
        loading_text: '',
        results: {},
        keys: [],
        res: {},
        chatoptions: {
            layout: {
                padding: {
                    left: 0,
                    right: 8,
                    top: 0,
                    bottom: 0,
                },
            },
            scales: {
                yAxes: [
                    {
                        ticks: {
                            display: true,
                            beginAtZero: true,
                        },
                        gridLines: {
                            display: true,
                        },
                    },
                ],
                xAxes: [
                    {
                        ticks: {
                            display: true,
                        },
                        gridLines: {
                            display: true,
                        },
                    },
                ],
            },
            legend: {
                display: true,
            },
            responsive: true,
            maintainAspectRatio: false,

        },
        chartdata: {
            labels: [],
            // datasets: [
            //   {
            //     label: "ENGLISH STUDIES",
            //     backgroundColor: "RGBA(189,13,19,0.32)",
            //     borderColor: "RGBA(37,0,191,1)",
            //     borderWidth: 1,
            //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            //     borderCapStyle: "round",
            //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            //   },
            //   {
            //     label: "MATHEMATICS",
            //     backgroundColor: "RGBA(43,0,180,0.32)",
            //     borderColor: "RGBA(37,0,191,1)",
            //     borderWidth: 1,
            //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            //     borderCapStyle: "round",
            //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            //   },
            //   {
            //     label: "NIGERIAN LANGUAGES",
            //     backgroundColor: "red",
            //     borderColor: "RGBA(37,0,191,1)",
            //     borderWidth: 1,
            //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            //     borderCapStyle: "round",
            //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            //   },
            // //   {
            // //     label: "BASIC SCIENCE AND TECHNOLOGY",
            // //     backgroundColor: "RGBA(37,0,191,0.32)",
            // //     borderColor: "RGBA(37,0,191,1)",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            // //   },
            // //   {
            // //     label: "PRE-VOCATIONAL STUDIES",
            // //     backgroundColor: "RGBA(37,0,191,0.32)",
            // //     borderColor: "RGBA(37,0,191,1)",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            // //   },
            // //   {
            // //     label: "NATIONAL VALUES",
            // //     backgroundColor: "RGBA(37,0,191,0.32)",
            // //     borderColor: "RGBA(37,0,191,1)",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54, 55, 43, 22, 20],
            // //   },
            // //   {
            // //     label: "ISLAMIC RELIGIOUS STUDIES",
            // //     backgroundColor: "RGBA(0,254,0,0.32)",
            // //     borderColor: "RGBA(0,254,0,1)",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40,80, 81, 56, 55, 40, 63, 59, 80, 81,12, 43, 65, 54],
            // //   },
            // //   {
            // //     label: "CHRISTIAN RELIGIOUS STUDIES",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // //   {
            // //     label: "CULTURE AND CREATIVE ART",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // //   {
            // //     label: "FRENCH LANGUAGE",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // //   {
            // //     label: "BUSINESS STUDIES",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // //   {
            // //     label: "ARABIC",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // //   {
            // //     label: "German Language",
            // //     backgroundColor: "#cf7373",
            // //     borderColor: "#d50707",
            // //     borderWidth: 1,
            // //     hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            // //     hoverBorderColor: "RGBA(0,255,0,0.99)",
            // //     borderCapStyle: "round",
            // //     data: [63, 59, 80, 81, 56, 55, 40, 63, 59, 80, 81,12,  55, 40,80, 81, 56, 55, 40, 63],
            // //   },
            // ],
            datasets: []
        },
        admissions:{}
    }),

    methods: {
        getAnalysis(url = false) {
            this.loading = true;
            let uri = url
                ? url
                : this.route(
                    "learners_enrollment.bece.admin.setup.result.getResultAnalysis"
                );
            axios
                .post(uri,this.filters)
                .then((res) => {
                    this.results = res.data.data;
                    for (const r in this.results[0]) {
                        if (r === 'subject_name' || r === 'tot_cadidate') {
                            // console.log(r);
                        } else {
                            this.keys.push(r)
                        }
                    }
                    this.getGraphData()
                })
                .catch((err) => {
                    console.log(err);
                })
                .finally(() => {
                    this.loading = false;
                    // this.loading_text = "";
                });
        },
        getRandomColor() {
            const letters = "0123456789ABCDEF";
            let color = "#";
            for (let i = 0; i < 6; i++) {
                color += letters[Math.floor(Math.random() * 16)];
            }
            return color;
        },
        getGraphData() {
            this.chartdata.labels = this.keys;
            this.results.forEach((result, i) => {
                const dataset = {
                    label: result.subject_name, // Use the subject_name as the label
                    backgroundColor: this.getRandomColor(),
                    borderColor: this.getRandomColor(),
                    borderWidth: 1,
                    hoverBackgroundColor: this.getRandomColor(),
                    hoverBorderColor: this.getRandomColor(),
                    borderCapStyle: "round",
                    data: [], // Initialize data as an empty array
                };
                this.keys.forEach((key) => {
                    dataset.data.push(result[key]);
                })
                this.chartdata.datasets.push(dataset);
            });
        },
        print() {
            this.$refs.easyPrint.print()
        },
        downloadCSV() {
            this.loading = true;
            this.loading_text = "Downloading please wait..";
            axios({
                url: route(
                    "learners_enrollment.bece.admin.setup.result.generateCSV"
                ),
                method: "post",
                responseType: "blob",
                data: {
                    filters:this.filters
                },
            })
                .then((response) => {
                    var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                    var fileLink = document.createElement("a");

                    fileLink.href = fileURL;

                    fileLink.setAttribute(
                        "download",

                        "BECE Results Analysis.csv"
                    );
                    document.body.appendChild(fileLink);

                    fileLink.click();
                })
                .catch((err) => { })
                .finally(() => {
                    this.loading = false;
                    this.loading_text = "";
                });
        },
        getBeceAdmissions() {
            let url = this.route('admission.getBeceAdmissions');
            axios.get(url)
                .then((res) => {
                    this.admissions = res.data
                    console.log(this.admissions);
                })
        },
    },
    mounted() {
        // this.getAnalysis()
        this.getBeceAdmissions()
    }
};
</script>

<style scoped>
@media print {
    .sn {
        max-width: 13px !important;
        width: 10px !important;
    }

    .subj_name {
        max-width: 110px !important;
        width: 110px !important;
    }

    .print {
        max-width: 50px !important;
        width: 45px !important;
    }
}
</style>
