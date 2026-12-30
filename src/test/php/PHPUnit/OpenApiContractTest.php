<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;

final class OpenApiContractTest extends TestCase
{
    private const string SPEC_REL_PATH = 'src/main/resources/openapi/zukunft_com_api.yaml';
    private const string API_REL_PATH = 'api';
    private const array HTTP_METHODS = ['get', 'post', 'put', 'delete', 'patch'];
    private const array METHOD_CHECKING_CONTROLLERS = ['job', 'json', 'updatePut', 'word'];

    public function test_all_api_directories_and_openapi_base_paths_match(): void
    {
        $spec = $this->parse_spec(ROOT_PATH . self::SPEC_REL_PATH);
        $api_dirs = $this->api_directories(ROOT_PATH . self::API_REL_PATH);

        $this->assertNotEmpty($api_dirs);
        foreach ($api_dirs as $dir) {
            $this->assertTrue(
                is_file(ROOT_PATH . self::API_REL_PATH . '/' . $dir . '/index.php'),
                'Missing index.php in api/' . $dir
            );
        }

        $spec_bases = array_keys($spec['base_methods']);
        sort($spec_bases);

        $missing_in_spec = array_values(array_diff($api_dirs, $spec_bases));
        $extra_in_spec = array_values(array_diff($spec_bases, $api_dirs));

        $this->assertSame([], $missing_in_spec, 'API directories missing from OpenAPI spec');
        $this->assertSame([], $extra_in_spec, 'OpenAPI base paths without matching api/ directory');
    }

    public function test_tags_operation_ids_and_schema_refs_are_consistent(): void
    {
        $spec = $this->parse_spec(ROOT_PATH . self::SPEC_REL_PATH);

        $this->assertNotEmpty($spec['tags']);
        $this->assertSame(
            count($spec['tags']),
            count(array_unique($spec['tags'])),
            'Duplicate tag declared in OpenAPI spec'
        );

        $used_tags = array_values(array_unique($spec['used_tags']));
        $undefined_tags = array_values(array_diff($used_tags, $spec['tags']));
        $unused_tags = array_values(array_diff($spec['tags'], $used_tags));

        $this->assertSame([], $undefined_tags, 'Operation references undeclared OpenAPI tag(s)');
        $this->assertSame([], $unused_tags, 'Declared OpenAPI tag(s) unused by any operation');

        $this->assertSame(
            count($spec['operation_ids']),
            count(array_unique($spec['operation_ids'])),
            'Duplicate operationId in OpenAPI spec'
        );

        $broken_refs = $this->find_broken_refs($spec['refs'], $spec['schemas']);
        $this->assertSame([], $broken_refs, 'Broken $ref pointer(s) in OpenAPI spec');
    }

    public function test_explicit_http_methods_in_controllers_are_documented(): void
    {
        $spec = $this->parse_spec(ROOT_PATH . self::SPEC_REL_PATH);
        $api_dirs = $this->api_directories(ROOT_PATH . self::API_REL_PATH);

        $missing = [];
        foreach ($api_dirs as $dir) {
            $code = (string)file_get_contents(ROOT_PATH . self::API_REL_PATH . '/' . $dir . '/index.php');
            // Match explicit handler comparisons like === rest_ctrl::PUT or !== rest_ctrl::PUT (ignoring fallback ?? GET)
            if (preg_match_all('/[!=]==?\s*rest_ctrl::(GET|POST|PUT|DELETE|PATCH)\b/', $code, $matches) > 0) {
                $documented = $spec['base_methods'][$dir] ?? [];
                foreach (array_unique($matches[1]) as $method) {
                    $method_lc = strtolower($method);
                    if (!in_array($method_lc, $documented, true)) {
                        $missing[] = $dir . ' ' . $method;
                    }
                }
            }
        }

        $this->assertSame([], $missing, 'Explicit controller HTTP method(s) missing from OpenAPI spec');
    }

    public function test_method_checking_controllers_have_no_stale_openapi_methods(): void
    {
        $spec = $this->parse_spec(ROOT_PATH . self::SPEC_REL_PATH);
        $controller_methods = [];
        foreach (self::METHOD_CHECKING_CONTROLLERS as $dir) {
            $code = (string)file_get_contents(ROOT_PATH . self::API_REL_PATH . '/' . $dir . '/index.php');
            $controller_methods[$dir] = $this->controller_handled_methods($code);
        }

        $stale = $this->find_stale_methods($spec['base_methods'], $controller_methods);

        $this->assertSame([], $stale, 'OpenAPI documents HTTP method(s) not handled by controller');
    }

    public function test_stale_method_detector_flags_unhandled_post_on_job(): void
    {
        $stale = $this->find_stale_methods(
            ['job' => ['get', 'post', 'put']],
            ['job' => ['get', 'put']]
        );

        $this->assertSame(['job POST'], $stale);
    }

    public function test_broken_ref_detector_reports_unknown_schema(): void
    {
        $broken = $this->find_broken_refs(
            ['#/components/schemas/Job', '#/components/schemas/DoesNotExist'],
            ['Job']
        );

        $this->assertSame(['#/components/schemas/DoesNotExist'], $broken);
    }

    /**
     * @return list<string>
     */
    private function api_directories(string $api_root): array
    {
        $entries = scandir($api_root);
        $dirs = [];
        if ($entries !== false) {
            foreach ($entries as $entry) {
                if ($entry !== '.' and $entry !== '..' and is_dir($api_root . '/' . $entry)) {
                    $dirs[] = $entry;
                }
            }
        }
        sort($dirs);
        return $dirs;
    }

    /**
     * Collect HTTP methods handled by a controller script. GET is always included because it is the
     * default fallback and often not compared explicitly.
     *
     * @return list<string>
     */
    private function controller_handled_methods(string $code): array
    {
        $methods = ['get'];
        if (preg_match_all('/[!=]==?\s*rest_ctrl::(GET|POST|PUT|DELETE|PATCH)\b/', $code, $matches) > 0) {
            foreach (array_unique($matches[1]) as $method) {
                $method_lc = strtolower($method);
                if (!in_array($method_lc, $methods, true)) {
                    $methods[] = $method_lc;
                }
            }
        }
        sort($methods);
        return $methods;
    }

    /**
     * @param array<string, list<string>> $spec_base_methods
     * @param array<string, list<string>> $controller_methods
     * @return list<string>
     */
    private function find_stale_methods(array $spec_base_methods, array $controller_methods): array
    {
        $stale = [];
        foreach ($controller_methods as $dir => $handled) {
            $documented = $spec_base_methods[$dir] ?? [];
            foreach ($documented as $method) {
                if (!in_array($method, $handled, true)) {
                    $stale[] = $dir . ' ' . strtoupper($method);
                }
            }
        }
        sort($stale);
        return $stale;
    }

    /**
     * @param list<string> $refs
     * @param list<string> $schemas
     * @return list<string>
     */
    private function find_broken_refs(array $refs, array $schemas): array
    {
        $schema_map = array_flip($schemas);
        $broken = [];
        foreach (array_unique($refs) as $ref) {
            $prefix = '#/components/schemas/';
            if (!str_starts_with($ref, $prefix) or !isset($schema_map[substr($ref, strlen($prefix))])) {
                $broken[] = $ref;
            }
        }
        sort($broken);
        return $broken;
    }

    /**
     * Lightweight, ext-yaml-free OpenAPI YAML scanner for contract checks.
     *
     * @return array{
     *     tags: list<string>,
     *     used_tags: list<string>,
     *     base_methods: array<string, list<string>>,
     *     operation_ids: list<string>,
     *     schemas: list<string>,
     *     refs: list<string>
     * }
     */
    private function parse_spec(string $file_path): array
    {
        $lines = file($file_path, FILE_IGNORE_NEW_LINES);
        $this->assertIsArray($lines, 'Could not read OpenAPI file: ' . $file_path);

        $tags = [];
        $used_tags = [];
        $base_methods = [];
        $operation_ids = [];
        $schemas = [];
        $refs = [];

        $section = '';
        $in_schemas = false;
        $in_op_tags = false;
        $current_base = '';

        foreach ($lines as $line) {
            if (preg_match('/^([a-zA-Z0-9_-]+):\s*$/', $line, $m) === 1) {
                $section = $m[1];
                $in_schemas = false;
                $in_op_tags = false;
                $current_base = '';
            } else {
                if (preg_match('/\$ref:\s*[\'"]?([^#\'"\s]*#\/[^\'"\s]+)[\'"]?/', $line, $m) === 1) {
                    $refs[] = $m[1];
                }

                if ($section === 'tags') {
                    if (preg_match('/^  - name:\s*[\'"]?([^\'"\s]+)[\'"]?\s*$/', $line, $m) === 1) {
                        $tags[] = $m[1];
                    }
                } elseif ($section === 'paths') {
                    if (preg_match('/^  (\/[^:\s]+):\s*$/', $line, $m) === 1) {
                        $parts = explode('/', trim($m[1], '/'));
                        $current_base = $parts[0];
                        $base_methods[$current_base] ??= [];
                        $in_op_tags = false;
                    } elseif ($current_base !== '' and preg_match('/^    ([a-z]+):\s*$/', $line, $m) === 1) {
                        $method = strtolower($m[1]);
                        if (in_array($method, self::HTTP_METHODS, true)
                            and !in_array($method, $base_methods[$current_base], true)) {
                            $base_methods[$current_base][] = $method;
                        }
                        $in_op_tags = false;
                    } elseif (preg_match('/^      tags:\s*$/', $line) === 1) {
                        $in_op_tags = true;
                    } elseif ($in_op_tags) {
                        if (preg_match('/^        - ([^\s]+)\s*$/', $line, $m) === 1) {
                            $used_tags[] = trim($m[1], "'\"");
                        } else {
                            $in_op_tags = false;
                        }
                    }
                    if (preg_match('/^      operationId:\s*[\'"]?([^\'"\s]+)[\'"]?\s*$/', $line, $m) === 1) {
                        $operation_ids[] = $m[1];
                    }
                } elseif ($section === 'components') {
                    if (preg_match('/^  schemas:\s*$/', $line) === 1) {
                        $in_schemas = true;
                    } elseif (preg_match('/^  [a-zA-Z0-9_-]+:\s*$/', $line) === 1) {
                        $in_schemas = false;
                    } elseif ($in_schemas and preg_match('/^    ([a-zA-Z0-9_.-]+):\s*$/', $line, $m) === 1) {
                        $schemas[] = $m[1];
                    }
                }
            }
        }

        return [
            'tags' => $tags,
            'used_tags' => $used_tags,
            'base_methods' => $base_methods,
            'operation_ids' => $operation_ids,
            'schemas' => $schemas,
            'refs' => $refs,
        ];
    }
}
