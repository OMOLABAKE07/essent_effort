<template>
    <div>
        <div class="main-card mb-4 card">
            <VueElementLoading spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="pe-7s-monitor icon-gradient bg-mean-fruit mr-2"></i>E
                Resources &nbsp;
                <b-badge href="#" variant="info" id="eresource" pill
                    ><i class="fa fa-question" aria-hidden="true"></i
                ></b-badge>
                <b-popover
                    :target="'eresource'"
                    :placement="'right'"
                    title="E Resources"
                    triggers="hover focus"
                    :content="'Students can view e-resource content'"
                >
                </b-popover>
            </div>
            <br class="card-body">
                <div class="row mb-3 p-3">
                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"
                                    >Session-Term</span
                                >
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.sessTermId"
                            >
                                <option value="">-- Select Term --</option>
                                <option
                                    v-for="ses_term in sesTermAll"
                                    :key="ses_term.id"
                                    :value="ses_term.id"
                                >
                                    {{
                                        ses_term.session_name +
                                        " - " +
                                        ses_term.term_name
                                    }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Programme</span>
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.progId"
                                @change="getClasses(filters.progId)"
                            >
                                <option value="">--Select Programme--</option>
                                <option
                                    v-for="prog in school_programmes"
                                    :key="prog.id"
                                    :value="prog.id"
                                >
                                    {{ prog.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span
                                    class="input-group-text"
                                    v-if="getClassesLoading == true"
                                >
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                    >Class</span
                                >
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.classSchId"
                                @change="getSubject(filter.classSchId)"
                            >
                                <option value="">-- Select Class --</option>
                                <option
                                    v-for="class_desc in class_descriptions"
                                    :key="class_desc.id"
                                    :value="class_desc.id"
                                >
                                    {{ class_desc.name }}
                                </option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-2">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span
                                    class="input-group-text"
                                    v-if="getSubjectLoading == true"
                                >
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                    >Subject</span
                                >
                            </div>
                            <select
                                class="form-control custom-select"
                                v-model="filter.subjectId"
                            >
                                <option value="">-- Select Subject --</option>
                                <option
                                    v-for="subj in subjects"
                                    :key="subj.subject_id"
                                    :value="subj.subject_id"
                                >
                                    {{ subj.subject_name }}
                                </option>
                            </select>
                        </div>
                    </div>

                </div>

                <div class="row button2 ">
                    <div class="col-md-3 pr-4">
                        <button style="width: 100% !important" @click="getResource()" class="btn btn-primary text-white text-capitalize">
                            Fetch E-Resource
                        </button>
                    </div>
                </div>

            <br>

             <div class="row p-2">

                <div class="col-md-12 col-12">
                    <div class="alert alert-info text-center"
                        v-if="
                            filter.sessTermId == '' ||
                            filter.progId == '' ||
                            filter.classSchId == '' ||
                            filter.subjectId == ''
                        "
                    >
                        <i class="fas fa-info-circle"></i>
                        <b>Select all filters to fetch Recorded Videos</b>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-xl-3" v-for="(rs,index) in resources" :key="index">
                    <a class="block block-link-pop text-center" href="#">
                        <div class="block-content block-content-full aspect-ratio-16-9 d-flex justify-content-center align-items-center">
                            <div>
                                
                                    <iframe v-if="rs.resource_links != null && rs.resource_links != ''" style="width:100%;" 
                                    frameborder="0" allowfullscreen="" :src="rs.resource_links"></iframe>
                                
                                <img v-else :src="'https://res.cloudinary.com/crownbirthltd/image/upload/v1605000468/ehbcsug6o5cbegf3w9ut.png'" style="width:152px">
                            </div>  
                        </div>
                    </a>
                    <div v-if="rs.resource_links != null && rs.resource_links != ''" class="font-w600 mt-3 text-uppercase text-center mb-2">{{rs.week_name}} - {{rs.topic}}</div>
                    <div v-else class="font-w600 mt-3 text-uppercase text-center mb-2">{{rs.week_name}} - No Content Added</div>
                </div><br><br><br>
            
               
                
            </div>



                <div class="row"><br /><br /><br /></div>
            </div>
        </div>
    </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";


import Trend from "vuetrend";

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
//   import Vue from 'vue'
//   import rate from 'vue-rate';
//   import 'vue-rate/dist/vue-rate.css'
//   Vue.use(rate);

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    // props: {

    // },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,

    },
    layout: (h, page) => h(Main, [page]),
    data() {
        return {
            heading: "Recorded Class",
            getClassesLoading: false,
            getSubjectLoading: false,
            RecordedLoading: false,
            subheading: "Recorded Class",
            icon: "vsm-icon pe-7s-display1",
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            school_programmes: {},
            subschid: this.$cookies.get("current_sub_school"),
            filter: {
                classSchId: "",
                subjectId: "",
                progId: "",
                sessTermId: "",
            },
            school_id: this.$page.props.auth.school.id,
            currentRecordedClass: "",
            recorded_videos: [],
            rating: false,
            stat: {},
            sesTermAll: "",
            class_descriptions: {},
            filters: {
                name: { value: "", keys: [module.name] },
            },
            subjects: {},
            resources:{},
        };
    },

    methods: {
        setCurrent(data) {
            this.currentRecordedClass = data;
        },

        getAllTerm() {
            this.loading = true;
            axios
                .get(this.route("api.get_session_term"))
                .then((res) => {
                    this.sesTermAll = res.data.data;
                })
                .catch((err) => {
                    this.$swal("Error", "Error", "error");
                })
                .finally(() => {
                    this.loading = false;
                    this.schemeLoading = false;
                });
        },

        getClasses() {
            this.filter.classSchId = "";
            this.getClassesLoading = true;

            // console.log(this.filter.progId, this.filter.sessTermId, 2233);
            axios
                .get("/api/classes/" + this.filter.progId)
                .then((res) => {
                    this.class_descriptions = res.data.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassesLoading = false;
                });
        },

        getSchoolProgrammes() {
            let url = this.route("api.getAllProgrammes");
            axios.get(url).then((res) => {
                this.school_programmes = res.data.data;
            });
        },

        getSubject() {
            this.filter.subjectId = "";
            this.getSubjectLoading = true;
            axios
                .get("/api/programme-subject/" + this.filter.progId)
                .then((res) => {
                    this.subjects = res.data.data;
                })
                .catch((err) => {
                    //   swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getSubjectLoading = false;
                });
        },


        getResource(filters = null, url = false){
        this.loading = true; 
        let uri = "/e_resources/fetch_e_resources";
        axios 
        .post(uri,this.filter)
        .then((res) => { 
            this.resources = res.data;
            this.resources.forEach(e => {
                if(e.resource_links.includes('youtu')){
                    e.resource_links = e.resource_links.replace("watch?v=", "embed/");
                }
            });
            this.loading = false;
        })
        .catch((err) => { 
            swal("Error", this.getMessage('failedMessage'), "error"); 
            this.loading = false; 
        }) 
        .finally(() => { 
            this.loading = false; 
        }); 
        }, 

        

        reloadData() {
            this.getAllTerm();
            this.getSchoolProgrammes();
        },
    },

    mounted: function () {
        this.reloadData();
        this.filter.sessTermId = this.$page.props.active_session.id;
    },
};
</script>


<style scoped>
.button2 {
    display: flex;
    justify-content: right;
}
</style>

