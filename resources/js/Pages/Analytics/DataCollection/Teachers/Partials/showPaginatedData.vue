<template>
  <div>
    <div>
          <div class="alert alert-info" style="font-size: 18px">
            <p class="mb-0">
              
                If the data you are trying to download is large (more than 600), it will be divided into batches of 600 records per download to prevent 
                network failure or breakage. 
            </p>
            <p>
              <strong> Note: </strong> 
              The first batch (600 records) is being downloaded by default.
            </p>
            <strong>
              Please CLICK on the paginated buttons below to download the different batches.
            </strong>
          </div>
      </div>
      <div> 
        <VueElementLoading :active="downloadLoading" spinner="line-scale" color="var(--primary)" :text="loadertext"/>

          <div class="pagination_style">
            <pagination class="pagination_style" :links="downloadData.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
          </div>
      </div>
  </div>
</template>
  
<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/Layout/Components/Pagination";
import toastr from "toastr"
export default {
    components:{
        VueElementLoading,
        Pagination
    },
  props: ['my_modal','session_term_id', 'school_type_id2', 'all_subjects', 'current', 'data', 'lga_id'],
    data(){
        return {
          downloadLoading:false,
          downloadData:{},
          filters:{},
          loadertext:'fetching data. Please wait...',
        }
    },
    
    methods:{
      closeMe(){
          this.my_modal.hide("show_data");
      },
      getNextPage(k){
        this.downloadExcel(k, this.data, this.lga_id)
      },
      getname() {
        let name = ''
        let type = this.current.type
        name = type.replace(/[__]/g, ' ').toUpperCase();
        name = name.toLowerCase().replace('total', ' ').toUpperCase();
        switch (type) {
          case 'subject_taught':
            let findSubjectname = this.all_subjects.find(el => el.id == this.current.subject_id).subject_name ?? null;

            name = 'Teachers by ' + findSubjectname + ' Subject taught';
            break;
          case 'teaching_male':
            name = 'Teaching male'
            break;

          case 'teaching_female':
            name = 'Teaching female'
            break;
          case 'non_teaching_male':
            name = 'Non Teaching male'
            break;
          case 'non_teaching_female':
            name = 'Non Teaching female'
            break;
          case 'retired_non_teaching':
            name = 'Retired Non Teaching'
            break;
          case 'retired_teaching':
            name = 'Retired  Teaching'
            break;
          case 'nce':
            name = 'NCE qualification'
            break;
          case 'total_teaching':
            name = ' Teaching'
            break;
          case 'total_non_teaching':
            name = ' Non Teaching'
            break;
          case 'total_retired':
            name = ' Retired'
            break;

          case 'hnd_with_teaching':
            name = 'HND with Teaching Qualification'
            break;
          case 'bsc_pgd_back':
            name = 'B.Sc WITH PGDE OR NCS BACKGROUND'
            break;
          case 'bed_stem':
            name = 'B.Ed/B.Sc (Ed) (S.T.E.M)'
            break;
          case 'bed_without_stem':
            name = 'B.Ed/B.Sc (Ed) without (S.T.E.M)'
            break;
          case 'med_stem':
            name = 'M.ED'
            break;
          case 'phd_with_teaching':
            name = 'P.HD WITH/WITHOUT TEACHING QUALIFICATION'
            break;


          default:
            break;
        }
        this.current.modal_name = name
        return name;

      },
      downloadExcel(url=false,data, lga_id) {
        this.current.type = data.type;
        if (data.type == "subject_taught")
          this.current.subject_id = data.subject_id;
        data.data_id = data.id
        data.lga_id = lga_id
        data.downloadtype = this.getname()
        this.downloadLoading = true;
        let uri = url ? url : "/datacollection/admin/teachers/get_teachers_excel_data";

        axios({
          url: uri,
          method: 'post',
          data: {
            school_type_id: this.school_type_id2,
            session_term_id: this.session_term_id, ...data
          },
        })
          .then(res => {
            this.downloadData=res.data
            this.downloadExcel2(data, lga_id)

          }).catch(() => {
            this.downloadLoading = false;
            toastr.error("Unbale to fetch data")

          })
      },
      downloadExcel2(data, lga_id) {
        this.current.type = data.type;
        this.loadertext="Building data. Please wait..."
        data.data_id = data.id
        data.lga_id = lga_id
        data.downloadtype = this.getname()
        this.downloadLoading = true;
        axios({
          url: route("datacollection.admin.teachers.build_teachers_excel"),
          method: 'post',
          data: {
            allData: this.downloadData,
            school_type_id: this.school_type_id2,
            session_term_id: this.session_term_id, ...data
          },
          responseType: 'blob',
        })
          .then(res => {
            var fileURL = window.URL.createObjectURL(new Blob([res.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', 'teachers_details.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
            this.downloadLoading = false;
          }).finally(() => {
            this.downloadLoading = false;

          })
      },
      
        
    },

    mounted(){
      this.downloadExcel(false,this.data, this.lga_id)
    }
    
}
</script>
  
  
<style scoped>
  .pointer{
    vertical-align: middle !important;
  }
  @media (min-width: 925px) and (max-width: 2080px) {
  
    .page-item.active .page-link {
        z-index: 1 !important;
        color: #fff !important;
        background-color: 7db117 !important;
        border-color: 7db117 !important;
        z-index: 1 !important;
        width: 61px !important;
        border-radius: 10px !important;
        text-align: center !important;
        border-color: #7db117 !important;
    }
    .page-item:last-child .page-link {
        border-top-right-radius: .25rem !important;
        border-bottom-right-radius: .25rem !important;
        width: 61px !important;
    }

    .page-item.active .page-link {
        z-index: 1 !important;
        color: #fff !important;
        background-color: #7db117 !important;
        border-color: #7db117 !important;
        width: 61px !important;
    }
    .pagination-sm .page-item:last-child .page-link {
        border-top-right-radius: .2rem !important;
        border-bottom-right-radius: .2rem !important;
        width: 61px !important;
        overflow-x:auto !important; 
    }
    .pagination li a {
      position: relative !important;
      display: block !important;
      padding: 0.5rem 0.75rem !important;
      margin-left: -1px !important;
      line-height: 1.25 !important;
      color: #7db117 !important;
      background-color: #fff !important;
      border: 1px solid #dee2e6 !important;
      width: 61px !important;
      text-align: center !important;
      border-radius: 10px !important;
    }
    .pagination:hover li:hover a:hover {
      background-color: #b5f13bd2 !important;
    }
    .pagination_style{
      overflow-x:auto !important; 
    }
    .pagination-sm .page-link {
      padding: .25rem .5rem;
      font-size: .99rem;
      line-height: 1.5;
      overflow-x:auto !important; 
    }
  
  }
    
 
  </style>