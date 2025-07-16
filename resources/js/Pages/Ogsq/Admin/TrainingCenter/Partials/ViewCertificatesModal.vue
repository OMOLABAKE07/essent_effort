<template>
    <div>
      <div class="modal-body">
        <h5 v-if="staff.user">Certificates for {{ staff.user.fname }} {{ staff.user.lname }}</h5>
  
        <!-- Document Viewer Section -->
        <div v-if="documentToView" class="document-viewer my-3 p-3 border rounded">
          <div class="d-flex justify-content-end mb-2">
              <a :href="documentToView" download class="btn btn-sm btn-success mr-2">Download</a>
              <button @click="closePreview" class="btn btn-sm btn-danger">Close Preview</button>
          </div>
          <img v-if="isImage(documentToView)" :src="documentToView" class="img-fluid" alt="Certificate Preview">
          <object v-else-if="isPdf(documentToView)" :data="documentToView" type="application/pdf" width="100%" height="500px">
              <p>Your browser does not support PDFs. <a :href="documentToView">Download the PDF</a>.</p>
          </object>
          <div v-else class="alert alert-warning">
              Preview is not available for this file type. <a :href="documentToView" target="_blank">Download the file</a> to view it.
          </div>
        </div>
  
        <!-- Document List Section -->
        <ul class="list-group list-group-flush" v-if="!documentToView">
          <li v-if="!hasDocuments" class="list-group-item">No documents uploaded for this staff member.</li>
          
          <li v-if="staff.cv" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-file-alt mr-2"></i>CV</span>
            <button @click="viewDocument(staff.cv)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.highest_degree" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-graduation-cap mr-2"></i>Highest Degree</span>
             <button @click="viewDocument(staff.highest_degree)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.employment_letter" class="list-group-item d-flex justify-content-between align-items-center">
             <span><i class="fas fa-file-signature mr-2"></i>Employment Letter</span>
            <button @click="viewDocument(staff.employment_letter)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.previous_work_exprience" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-briefcase mr-2"></i>Previous Work Experience</span>
            <button @click="viewDocument(staff.previous_work_exprience)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.cac_certificate" class="list-group-item d-flex justify-content-between align-items-center">
             <span><i class="fas fa-certificate mr-2"></i>CAC Certificate</span>
            <button @click="viewDocument(staff.cac_certificate)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.level1_qaa_certificate" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-certificate mr-2"></i>Level 1 QAA Certificate</span>
            <button @click="viewDocument(staff.level1_qaa_certificate)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.level3_qaa_certificate" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-certificate mr-2"></i>Level 3 QAA Certificate</span>
            <button @click="viewDocument(staff.level3_qaa_certificate)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
          <li v-if="staff.iqam_certificate" class="list-group-item d-flex justify-content-between align-items-center">
            <span><i class="fas fa-certificate mr-2"></i>IQAM Certificate</span>
            <button @click="viewDocument(staff.iqam_certificate)" class="btn btn-sm btn-outline-primary">View</button>
          </li>
        </ul>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" @click="$emit('close')">Close</button>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    props: ['staff'],
    data() {
        return {
            documentToView: null,
        };
    },
    computed: {
      hasDocuments() {
        const { cv, highest_degree, employment_letter, previous_work_exprience, cac_certificate, level1_qaa_certificate, level3_qaa_certificate, iqam_certificate } = this.staff;
        return cv || highest_degree || employment_letter || previous_work_exprience || cac_certificate || level1_qaa_certificate || level3_qaa_certificate || iqam_certificate;
      }
    },
    methods: {
        viewDocument(url) {
            this.documentToView = url;
        },
        closePreview() {
            this.documentToView = null;
        },
        isImage(url) {
            if (!url) return false;
            const extension = url.split('.').pop().toLowerCase();
            return ['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(extension);
        },
        isPdf(url) {
            if (!url) return false;
            return url.toLowerCase().endsWith('.pdf');
        }
    }
  }
  </script>
  <style scoped>
  .list-group-item i {
      color: #0d6efd;
  }
  .document-viewer {
      min-height: 500px;
  }
  </style>