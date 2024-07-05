<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>

    <transition name="fade" mode="out-in">
      <div>
        <div class="card-hover-shadow-2x mb-3 card">
          <div class="card-body">
            <div class="scroll-area-lg">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div>
                <div class="row">
                  <!-- v-for="(s, i) in sims.data"
                    :key="i" -->
                  <div class="col-md-3 mt-2 mb-2">
                    <div
                      class="card border shadow-md"
                      style="height: 90% !important"
                    >
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between mt-2 mb-3">
                          <div></div>
                          <div class="input-group w-25 d-none">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.session_term_id"
                              @change="getAnalyticsData()"
                            >
                              <option value="">--select--</option>
                              <option
                                v-for="item in session_term"
                                :key="item.id"
                                :value="item.id"
                              >
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="mb-2 text-center">
                          <h6 style="font-size: 20px !important">
                            <strong>SCHOOL SPA LIST</strong>
                          </h6>
                        </div>
                        <div class="my-2 mt-4 mb-2">
                          <button
                            class="btn btn-success btn-sm float-right"
                            type="button"
                            @click="downloadExcel"
                          >
                            DOWNLOAD &nbsp;&nbsp;<i
                              class="dropdown-icon lnr-inbox"
                            ></i>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!--  -->
                  <div class="col-md-3 mt-2 mb-2">
                    <div
                      class="card shadow-md border"
                      style="height: 90% !important"
                    >
                      <div class="card-body" style="cursor: pointer">
                        <div class="d-flex justify-content-between mt-1 mb-2">
                          <div></div>
                          <div class="input-group w-25">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Filter</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters.session_term_id"
                              @change="getAnalyticsData()"
                            >
                              <option value="">--select--</option>
                              <option
                                v-for="item in session_term"
                                :key="item.id"
                                :value="item.id"
                              >
                                {{ item.session_name }} {{ item.term_name }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="mb-1 text-center">
                          <h6 style="font-size: 20px !important">
                            <strong>SCHOOL HOS LIST</strong>
                          </h6>
                        </div>
                        <div class="my-2 mt-2 mb-2">
                          <button
                            class="btn btn-success btn-sm float-right"
                            type="button"
                            @click="downloadHosExcelList"
                          >
                            DOWNLOAD <i class="dropdown-icon lnr-inbox"></i>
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

      filters: {
        session_id: "",
      },
    };
  },
  mounted() {
    this.getSessionTerm();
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
  },

  layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
