<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

    <transition name="fade" mode="out-in">
      <div>
        <div class="card">
          <div class="card-body">
            <div>
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
              <div>
                <div class="alert alert-warning text-center">
                  <i class="fas fa-info-circle"></i>
                  <b>CLICK ON THE DOWNLOAD BUTTON TO DOWNLOAD SPECIFIC LIST YOU
                    WANT</b>
                </div>
                <div class="row">
                  <div class="col-md-3 mt-2 mb-2">
                    <div class="card border shadow-md" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between mt-2 mb-3">
                          <div></div>
                          <div class="input-group w-50 d-none">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id"
                              @change="getAnalyticsData()">
                              <option value="">--select--</option>
                              <option v-for="item in session_term" :key="item.id" :value="item.id">
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="mb-2 text-center">
                          <h6 class="head">
                            <strong>SCHOOL SPA LIST</strong>
                          </h6>
                        </div>
                        <div class="my-1 mt-2 mb-1">
                          <button class="btn btn-success btn-sm float-right" type="button" @click="downloadExcel">
                            DOWNLOAD &nbsp;&nbsp;<i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-3 mt-2 mb-2">
                    <div class="card border shadow-md" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between mt-2 mb-3">
                          <div></div>
                          <div class="input-group w-50 d-none">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id">
                              <option value="">--select--</option>
                              <option v-for="item in session_term" :key="item.id" :value="item.id">
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="mb-2 text-center">
                          <h6 class="head">
                            <strong>MOEST LIST</strong>
                          </h6>
                        </div>
                        <div class="my-1 mt-1 mb-1">
                          <button class="btn btn-success btn-sm float-right" type="button" @click="downloadMoestList">
                            DOWNLOAD &nbsp;&nbsp;<i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <div class="col-md-3 mt-2 mb-2">
                    <div class="card shadow-md border" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between">
                          <div></div>
                          <div class="input-group w-50">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id"
                              @change="getAnalyticsData()">
                              <option value="">--select--</option>
                              <option v-for="item in session_term" :key="item.id" :value="item.id">
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="text-center">
                          <h6 class="head">
                            <strong>SCHOOL HOS LIST</strong>
                          </h6>
                        </div>
                        <div class="my-1">
                          <button class="btn btn-success btn-sm float-right" type="button"
                            @click="downloadHosExcelList">
                            DOWNLOAD <i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <div class="col-md-3 mt-2 mb-2">
                    <div class="card shadow-md border" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between p-0">
                          <div></div>
                          <div class="input-group w-50">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select class="form-control custom-select" v-model="filters.session_term_id"
                              @change="getAnalyticsData()">
                              <option value="">--select--</option>
                              <option v-for="item in session_term" :key="item.id" :value="item.id">
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="text-center">
                          <h6 class="head">
                            <strong>ENROLLMENT ANAL. LIST</strong>
                          </h6>
                        </div>
                        <div class="my-1">
                          <button class="btn btn-success btn-sm float-right" type="button"
                            @click="downloadExcelEnrollmentList">
                            DOWNLOAD <i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-5 mt-2 mb-2">
                    <div class="card shadow-md border" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between p-0">
                          <div class="row">
                            <div class="col-md-4 mb-2">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">L.G.A</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.lga_id" required>
                                  <option value="">-- choose --</option>
                                  <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-4 mb-2">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Filter</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.admission_id">
                                  <option value="">--select--</option>
                                  <option v-for="(item, idx) in admissions" :key="idx" :value="item.id">
                                    {{ item.admission_name }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-4 mb-2">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Category</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.school_cat_type">
                                  <!-- <option value="">--select--</option> -->
                                  <option value="">All</option>
                                  <option value="Private">Private</option>
                                  <option value="public">public</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="text-center mt-1">
                          <h6 class="head">
                            <strong>BECE DOWNLOAD. LIST</strong>
                          </h6>
                        </div>
                        <div class="my-1">
                          <button class="btn btn-success btn-sm float-right" type="button"
                            :disabled="!filters.lga_id || !filters.admission_id" @click="downloadBeceEnrollmentList">
                            DOWNLOAD <i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-md-5 mt-2 mb-2">
                    <div class="card border shadow-md" style="height: 90% !important">
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between p-0">
                          <div class="row">
                            <div class="col-md-4 mb-2">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">L.G.A</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.lga_id" required>
                                  <option value="">-- choose --</option>
                                  <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-4 mb-2">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Category</span>
                                </div>
                                <select class="form-control custom-select" v-model="filters.school_cat_type">
                                  <!-- <option value="">--select--</option> -->
                                  <option value="">All</option>
                                  <option value="aprivate">A.Private</option>
                                  <option value="uprivate">U.Private</option>
                                  <option value="public">Public</option>
                                </select>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="mb-2 text-center">
                          <h6 class="head">
                            <strong>Senior Secondary Students</strong>
                          </h6>
                        </div>
                        <div class="my-1 mt-1 mb-1">
                          <button class="btn btn-success btn-sm float-right" type="button"
                            @click="downloadAllSeniorSecondaryStudents">
                            DOWNLOAD &nbsp;&nbsp;<i class="dropdown-icon lnr-inbox"></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- <div v-else class="alert alert-info shadow-sm">
                <p>No record found</p>
              </div> -->
            </div>
          </div>
          <!-- <div class="text-right card-footer">
            <pagination
              :links="sims.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div> -->
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import { bus } from "@/app.js";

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

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  data() {
    return {
      heading: "Download List",
      subheading: ".",
      icon: "pe-7s-keypad icon-gradient bg-tempting-azure",
      loading: false,

      session_term: {},
      ogunLgas: {},

      filters: {
        session_id: "",
        admission_id: "",
        lga_id: "",
      },
      admissions: {},
    };
  },
  mounted() {
    this.getSessionTerm();
    this.fetchLga();
    this.getBeceAdmission();
  },
  methods: {
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },

    downloadAllSeniorSecondaryStudents() {
      this.loading = true;
      axios({
        url: route("downloadSenSecStudent"),
        method: "post",
        responseType: "blob",
        data: this.filters,
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "senior_secondary_students.csv");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    downloadExcel() {
      this.loading = true;
      axios({
        url: route("exceldownloadspa"),
        method: "post",
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "school_spa_list.xlsx");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    downloadHosExcelList() {
      this.loading = true;
      axios({
        url: route("exceldownloadhoslist"),
        method: "post",
        responseType: "blob",
        data: {
          filters: this.filters,
        },
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "school_hos_list.xlsx");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    downloadExcelEnrollmentList() {
      this.loading = true;
      axios({
        url: route("downloadExcelEnrollmentList"),
        method: "post",
        responseType: "blob",
        data: {
          filters: this.filters,
        },
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "school_enrollment_list.xlsx");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    downloadBeceEnrollmentList() {
      this.loading = true;
      axios({
        url: route("becedownloadExcelList"),
        method: "post",
        responseType: "blob",
        data: {
          filters: this.filters,
        },
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "bece_download_list.xlsx");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    downloadMoestList() {
      this.loading = true;
      axios({
        url: route("downloadExcelMoestList"),
        method: "post",
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "MOEST_list.xlsx");

          document.body.appendChild(fileLink);

          fileLink.click();
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getBeceAdmission() {
      axios.get("get-bece-list").then((res) => {
        this.admissions = res.data;
      });
    },
    fetchLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => { });
    },
  },

  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
.head {
  font-size: 20px !important;
}
</style>
