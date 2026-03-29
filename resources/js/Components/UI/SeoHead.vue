<template>
  <Head>
    <!-- Primary meta -->
    <title>{{ meta.title }}</title>
    <meta name="description" :content="meta.description" />
    <meta v-if="meta.keywords" name="keywords" :content="meta.keywords" />

    <!-- Canonical -->
    <link v-if="meta.canonical" rel="canonical" :href="meta.canonical" />

    <!-- Robots -->
    <meta name="robots" :content="meta.noindex ? 'noindex, nofollow' : 'index, follow'" />

    <!-- Open Graph -->
    <meta property="og:title"       :content="meta.og_title || meta.title" />
    <meta property="og:description" :content="meta.og_description || meta.description" />
    <meta property="og:image"       :content="meta.og_image" />
    <meta property="og:url"         :content="meta.og_url || meta.canonical" />
    <meta property="og:type"        :content="meta.og_type || 'website'" />
    <meta property="og:site_name"   :content="siteName" />
    <meta property="og:locale"      content="id_ID" />

    <!-- Twitter Card -->
    <meta name="twitter:card"        content="summary_large_image" />
    <meta name="twitter:title"       :content="meta.twitter_title || meta.title" />
    <meta name="twitter:description" :content="meta.twitter_description || meta.description" />
    <meta name="twitter:image"       :content="meta.twitter_image || meta.og_image" />

    <!-- JSON-LD Structured Data -->
    <template v-if="meta.schema && meta.schema.length">
      <component
        v-for="(schema, i) in meta.schema"
        :key="i"
        :is="'script'"
        type="application/ld+json"
        v-html="JSON.stringify(schema, null, 2)"
      />
    </template>
  </Head>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'

defineProps({
  meta: {
    type: Object,
    required: true,
  },
  siteName: {
    type: String,
    default: 'SRD Bus',
  },
})
</script>
