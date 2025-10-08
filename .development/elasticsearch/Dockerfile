FROM docker.elastic.co/elasticsearch/elasticsearch:8.11.0

RUN elasticsearch-plugin install --batch analysis-icu && \
    elasticsearch-plugin install --batch analysis-phonetic

COPY .development/elasticsearch/conf.d/elasticsearch.yml /usr/share/elasticsearch/config/
COPY .development/elasticsearch/conf.d/jvm.options /usr/share/elasticsearch/config/

USER elasticsearch

EXPOSE 9200 9300

# Health check
HEALTHCHECK --interval=30s --timeout=30s --start-period=30s --retries=3 \
    CMD curl -f http://localhost:9200/_cluster/health || exit 1
