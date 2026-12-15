<?php

namespace MailerLite\Endpoints;

class Campaign extends AbstractEndpoint
{
    public const EDITOR_SIMPLE = 'simple';

    protected string $endpoint = 'campaigns';

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function create(array $params): array
    {
        return $this->httpLayer->post(
            $this->buildUri($this->endpoint),
            $params
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function find(string $campaignId): array
    {
        return $this->httpLayer->get(
            $this->buildUri($this->endpoint) . "/{$campaignId}"
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function get(array $params): array
    {
        return $this->httpLayer->get(
            $this->buildUri($this->endpoint, $params)
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function update(string $campaignId, array $params): array
    {
        return $this->httpLayer->put(
            $this->buildUri($this->endpoint) . "/{$campaignId}",
            $params
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function delete(string $campaignId): array
    {
        return $this->httpLayer->delete(
            $this->buildUri($this->endpoint . "/{$campaignId}")
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function schedule(string $campaignId, array $params): array
    {
        return $this->httpLayer->post(
            $this->buildUri("{$this->endpoint}/{$campaignId}/schedule"),
            $params
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function cancel(string $campaignId): array
    {
        return $this->httpLayer->post(
            $this->buildUri("{$this->endpoint}/{$campaignId}/cancel"),
            []
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function startDeliverabilityCheck(string $campaignId): array
    {
        return $this->httpLayer->post(
            $this->buildUri("{$this->endpoint}/{$campaignId}/deliverability-checks"),
            []
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function getDeliverabilityCheck(string $campaignId, string $checkId): array
    {
        return $this->httpLayer->get(
            $this->buildUri("{$this->endpoint}/{$campaignId}/deliverability-checks/{$checkId}")
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function getSubscriberActivity(string $campaignId, array $params): array
    {
        return $this->httpLayer->post(
            $this->buildUri("{$this->endpoint}/{$campaignId}/reports/subscriber-activity"),
            $params
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function getEcommerceStats(string $campaignId, array $params): array
    {
        return $this->httpLayer->get(
            $this->buildUri("{$this->endpoint}/{$campaignId}/reports/ecommerce", $params)
        );
    }

    /**
     * @param array<string, mixed> $params
     *
     * @return array<string, mixed>
     */
    public function getEcommerceOrders(string $campaignId, array $params): array
    {
        return $this->httpLayer->get(
            $this->buildUri("{$this->endpoint}/{$campaignId}/reports/ecommerce/orders", $params)
        );
    }
}
