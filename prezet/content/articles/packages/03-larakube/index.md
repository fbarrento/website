---
title: "LaraKube: A Developer Internal Portal for Kubernetes Infrastructure"
date: 2026-03-29
excerpt: "What if deploying to Kubernetes felt as simple as pushing a PR? LaraKube bridges the gap between DevOps and developers with a unified portal for multi-cloud infrastructure."
image: /img/ogimages/larakube-developer-internal-portal-for-kubernetes.webp
author: francisco
tags:
  - laravel
  - kubernetes
  - devops
  - php
  - open-source
slug: larakube-developer-internal-portal-for-kubernetes
---

![](images/articles/packages/03-larakube-hero.webp)

Kubernetes is powerful. But for most development teams, it's also a wall. DevOps engineers build the infrastructure, developers deploy their code, and the gap between those two worlds is where friction lives — YAML files, kubectl commands, cloud provider dashboards, and tribal knowledge that never gets documented.

I built [LaraKube](https://github.com/runtimephp/larakube) to close that gap.

## The Problem

Every team I've worked with hits the same pattern. DevOps provisions infrastructure, writes runbooks, and hopes developers follow them. Developers just want to ship code and not think about ingress controllers or node pools.

Platforms like Vercel and Laravel Cloud solved this for their ecosystems — one PR is all it takes to deploy. But what if you're running your own Kubernetes clusters across multiple cloud providers? What if you need that same developer experience, but on infrastructure you control?

That's LaraKube: a Developer Internal Portal that lets organizations provision Kubernetes infrastructure across cloud providers, while developers deploy applications with a single PR or MR.

## What LaraKube Does

At its core, LaraKube is a self-hosted platform that unifies infrastructure management:

- **Multi-Cloud Providers** — Connect Hetzner, DigitalOcean, and more from a single interface
- **Organization Management** — Teams and roles with multi-tenant isolation
- **Server Provisioning** — Create, list, sync, and manage servers across providers
- **Web Dashboard** — A React-based UI built with Inertia.js and Tailwind CSS
- **CLI Interface** — Full Artisan command suite for infrastructure operations
- **Security First** — API tokens are validated against provider APIs and encrypted at rest

## The Tech Stack

LaraKube is built on Laravel 12 with a modern stack that prioritizes developer experience and code quality:

| Layer | Technology |
|-------|-----------|
| Framework | Laravel 12 |
| Frontend | React 19, Inertia.js v2, Tailwind CSS v4 |
| Testing | Pest 4, PHPStan (Larastan), Rector |
| Auth | Laravel Sanctum |
| Code Style | Laravel Pint, ESLint, Prettier |

The requirements are straightforward — PHP 8.4+, Node.js 22+, and SQLite (or MySQL/PostgreSQL if you prefer).

## Getting Started

Setting up LaraKube locally is simple:

```bash
git clone https://github.com/runtimephp/larakube.git
cd larakube

composer install
npm install

cp .env.example .env
php artisan key:generate
php artisan migrate

npm run build
```

For development, a single command starts everything — web server, queue worker, logs, and Vite:

```bash
composer run dev
```

## CLI-First Approach

One thing I focused on was making the CLI a first-class citizen. Every operation you can do in the dashboard, you can do from the terminal:

```bash
# Authentication
php artisan user:register
php artisan user:login

# Organization management
php artisan organization:create
php artisan organization:select

# Cloud provider integration
php artisan cloud-provider:add
php artisan cloud-provider:list

# Server management
php artisan server:create
php artisan server:list
php artisan server:show
php artisan server:delete
```

This matters because infrastructure automation shouldn't require a browser. CI/CD pipelines, scripts, and power users all benefit from a solid CLI.

## Testing Standards

If you've followed my previous articles, you know I care about testing. LaraKube maintains strict quality standards:

```bash
composer test
```

This single command runs:
- **Type coverage** at 100% with Pest
- **Code coverage** at 100% for unit and feature tests
- **Code style** enforcement via Pint, Rector, and ESLint
- **Static analysis** through PHPStan and TypeScript checks

Individual checks are available too:

```bash
composer test:type-coverage  # Pest type coverage (100%)
composer test:unit           # Pest tests with code coverage (100%)
composer test:lint           # Pint + Rector + ESLint
composer test:types          # PHPStan + TypeScript
```

100% coverage isn't just a number — it's a commitment that every code path is verified and every change is safe to ship.

## Why Build This?

The DevOps ecosystem is full of tools, but most of them are built for DevOps engineers. Backstage, Port, and Cortex are powerful, but they're complex to set up and opinionated about workflows.

LaraKube takes a different approach. It's built with Laravel, so PHP developers can extend it naturally. It prioritizes the developer experience — the person who just wants to deploy their app shouldn't need to understand Helm charts.

And because it's self-hosted and open source, you keep full control over your infrastructure and data.

## What's Next

LaraKube is actively being developed across 10 milestones. The foundation is solid — multi-cloud providers, server management, and a clean architecture that's ready to grow. Here's the roadmap:

1. **Deploy a Kubernetes Cluster** — Provisioning pipeline, state machine, selective rollback, bastion + Ansible, Cilium CNI, single-CP + HA topologies across Multipass and Hetzner
2. **Gateway API + TLS** — Cilium Gateway API, cert-manager, Let's Encrypt, working HTTPRoute
3. **Applications + Build Pipeline** — Application model, container registry config, runtime images, Kaniko builds, Trivy scanning
4. **Deploy Applications** — Deployment API, manifest generation, deploy via bastion, status tracking
5. **Secrets Management** — External Secrets Operator + Vault integration, developer secrets API
6. **Multi-tenancy + RBAC + Policies** — Namespace isolation, resource quotas, Kyverno policies, scoped access
7. **Monitoring + Observability** — Prometheus + Grafana + Loki via Ansible, per-namespace dashboards
8. **GitOps + ArgoCD** — ArgoCD as a cluster add-on, manifest Git commits, deployment history
9. **Additional Cloud Providers** — DigitalOcean (self-managed kubeadm), provider pattern documented
10. **Autoscaling + Disaster Recovery** — Cluster autoscaler, HPA, etcd backup automation, restore procedures

## Try It Out

Check out [LaraKube on GitHub](https://github.com/runtimephp/larakube) and give it a spin. If you're running Kubernetes infrastructure and want a better developer experience for your team, this is built for you.

Feedback, contributions, and ideas are always welcome. Let's make Kubernetes accessible to every developer.
